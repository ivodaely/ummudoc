<?php
// upload_spk.php  —  Multi Nota Retur edition

$api_key  = '0c4217c0-fb06-11ef-a54d-f624ed959f17'; // replace with your real key
$model_id = '100b5fac-7dd8-4dfe-8e28-755c06c17702'; // your model id

/*
 * ============================================================================
 *  FIELD LABELS — must match the labels your Nanonets model emits.
 *
 *  The single most important NEW field for multi-Nota documents is LABEL_NOMOR
 *  (the Nota Retur number, e.g. "0263/YDI/NR/APR/2026"). It is the key used to
 *  group pages that belong to the same Nota. If your model does not yet emit a
 *  per-page Nota number, add that field to the model and set LABEL_NOMOR to it.
 *  Without it, a Nota that spans several pages cannot be reassembled reliably.
 *
 *  The other header labels are optional: getValue() returns '-' when absent, so
 *  the code keeps working and simply leaves those cells blank.
 * ============================================================================
 */
const LABEL_NOMOR_NOTA     = 'Nomor_Nota';            // Nota Retur number  (GROUPING KEY)
const LABEL_NPWP_PENJUAL   = 'NPWP_Penjual';
const LABEL_NAMA_PENJUAL   = 'Nama_Penjual';
const LABEL_ALAMAT_PENJUAL = 'Alamat_Penjual';
const LABEL_TANGGAL        = 'Tanggal_Nota';            // model label, NOT "Tanggal"
const LABEL_JUMLAH_HARGA   = 'HargaJual_Dikembalikan'; // JUMLAH HARGA JUAL YANG DIKEMBALIKAN
const LABEL_JUMLAH_PPN     = 'JumlahPPN';              // JUMLAH PPN YANG DIKURANGKAN
const LABEL_JUMLAH_TOTAL   = 'JumlahTotal';            // JUMLAH KESELURUHAN
// NOTE: the model has no currency field — Mata Uang is derived from the table
// cells (e.g. "JPY 2,076.00"); IDR pages are unmarked. See detectCurrency().

if (!isset($_FILES['spk_file']) || $_FILES['spk_file']['error'] !== UPLOAD_ERR_OK) {
  http_response_code(400);
  echo json_encode(['error' => 'File upload failed']);
  exit;
}

$temp_path = $_FILES['spk_file']['tmp_name'];

// ---- Send file to Nanonets API ----
$curl = curl_init();
curl_setopt_array($curl, [
  CURLOPT_URL => "https://app.nanonets.com/api/v2/OCR/Model/$model_id/LabelFile/",
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_POST => true,
  CURLOPT_USERPWD => "$api_key:",
  CURLOPT_POSTFIELDS => ['file' => new CURLFile($temp_path)]
]);
$response = curl_exec($curl);
$err = curl_error($curl);
curl_close($curl);

if ($err) {
  http_response_code(500);
  echo json_encode(['error' => 'API request failed', 'detail' => $err]);
  exit;
}

$data = json_decode($response, true);
if (!$data || !isset($data['result'])) {
  http_response_code(500);
  echo json_encode(['error' => 'Invalid JSON from API']);
  exit;
}

/* ---------------------------------------------------------------------------
 * Helpers
 * ------------------------------------------------------------------------- */

// Fetch a field value by label (case-insensitive) from ONE page's predictions.
function getValue($predictions, $label) {
  foreach ($predictions as $field) {
    if (isset($field['label']) && strtolower($field['label']) === strtolower($label)) {
      $v = trim($field['ocr_text'] ?? '');
      return $v === '' ? '-' : $v;
    }
  }
  return '-';
}

function cellBlank($v) {
  $v = trim((string)$v);
  return $v === '' || $v === '-';
}

// Row carries a Faktur but no item data (the "top half" stranded at a page bottom).
function isFakturOnly($r) {
  if (cellBlank($r['Faktur_Pajak'])) return false;
  foreach (['Nama_Barang', 'QTY', 'Amount', 'Total_Amount'] as $k) {
    if (!cellBlank($r[$k])) return false;
  }
  return true;
}

// Row carries item data but no Faktur (the "bottom half" carried to a page top).
function isItemOnly($r) {
  if (!cellBlank($r['Faktur_Pajak'])) return false;
  foreach (['Nama_Barang', 'QTY', 'Amount', 'Total_Amount'] as $k) {
    if (!cellBlank($r[$k])) return true;
  }
  return false;
}

// Merge a Faktur stranded at a page break with its item that landed on the next page.
// In these documents the Faktur Pajak is always printed ABOVE its item, so a split
// is always [faktur-only row] then [item-only row]. We deliberately do NOT merge the
// reverse order: an item-only row followed by a faktur-only row is a legitimate
// multi-item continuation (one Faktur covering several barang), not a split — pairing
// it with the next stranded Faktur would steal the row from the Faktur above it.
function stitchPageBreaks($items) {
  $out = []; $n = count($items); $i = 0;
  while ($i < $n) {
    $cur = $items[$i];
    if (isFakturOnly($cur) && $i + 1 < $n && isItemOnly($items[$i + 1])) {
      $next = $items[$i + 1];
      $next['Faktur_Pajak'] = $cur['Faktur_Pajak'];
      $out[] = $next; $i += 2; continue;
    }
    $out[] = $cur; $i++;
  }
  return $out;
}

// One Faktur Pajak can cover several consecutive items; blank rows inherit the
// Faktur printed above them. Forward-fill so every exported row is self-describing.
function forwardFillFaktur($items) {
  $last = '-';
  foreach ($items as &$it) {
    if (!cellBlank($it['Faktur_Pajak'])) {
      $last = $it['Faktur_Pajak'];
    } elseif (!cellBlank($last)) {
      $it['Faktur_Pajak'] = $last;
    }
  }
  unset($it);
  return $items;
}

// Strip a leading currency code from a numeric cell, e.g. "JPY 2,076.00" -> "2,076.00".
function stripCurrency($s) {
  return preg_replace('/^\s*[A-Z]{3}\s+/', '', trim((string)$s));
}

// The model has no currency field. Derive it from the table's numeric cells:
// foreign currencies are prefixed ("JPY 2,076.00"); IDR pages are unmarked.
function detectCurrency($predictions) {
  $known = ['IDR','JPY','USD','THB','EUR','SGD','CNY','MYR','KRW','GBP','AUD'];
  foreach ($predictions as $field) {
    if (strtolower($field['type'] ?? '') === 'table' && isset($field['cells'])) {
      foreach ($field['cells'] as $cell) {
        $lab = strtolower($cell['label'] ?? '');
        if (in_array($lab, ['amount', 'total', 'total_amount'], true)) {
          if (preg_match('/\b([A-Z]{3})\b/', $cell['text'] ?? '', $m) && in_array($m[1], $known, true)) {
            return $m[1];
          }
        }
      }
    }
  }
  return 'IDR';
}

// Parse an Indonesian- or US-formatted number string to a float (or null).
function toNumber($s) {
  $s = trim((string)$s);
  if ($s === '' || $s === '-') return null;
  $s = preg_replace('/[^0-9.,-]/', '', $s);
  if ($s === '' || $s === '-') return null;
  $dots = substr_count($s, '.');
  $commas = substr_count($s, ',');
  if ($dots && $commas) {
    // the rightmost separator is the decimal point
    if (strrpos($s, '.') > strrpos($s, ',')) { $s = str_replace(',', '', $s); }
    else { $s = str_replace('.', '', $s); $s = str_replace(',', '.', $s); }
  } elseif ($commas === 1 && preg_match('/,\d{1,2}$/', $s)) {
    $s = str_replace(',', '.', $s);
  } elseif ($dots === 1 && preg_match('/\.\d{1,2}$/', $s)) {
    // already a decimal point
  } else {
    $s = str_replace([',', '.'], '', $s); // separators are thousands -> strip
  }
  return is_numeric($s) ? (float)$s : null;
}

// The Nota number is OCR'd inconsistently across pages of the SAME Nota, e.g.
// "0277 / YDI / NR / MAY / 2026" on one page and "0277/YDI/NR/MAY/2026" on the
// next. Stripping all whitespace gives one canonical key so multi-page Notas
// group together instead of splitting — and a cleaner value for the export.
function normalizeNomor($s) {
  $s = preg_replace('/\s+/', '', (string)$s);
  return ($s === '' ) ? '-' : $s;
}

// Extract the line-item table from ONE page's predictions.
//
// The model is inconsistent about the line total:
//   - pages WITHOUT a Faktur column put the line total in cell label "Total".
//   - pages WITH a Faktur column put the line total in "Total_Amount", while
//     "Total" then holds the Nota grand total (same value as JumlahTotal).
// We therefore prefer Total_Amount, and only fall back to "Total" when a row has
// no Total_Amount AND looks like a real item — so the grand total never leaks in.
function extractLineItems($predictions) {
  $items = [];
  foreach ($predictions as $field) {
    if (strtolower($field['type'] ?? '') === 'table' && isset($field['cells'])) {
      $rows = [];
      foreach ($field['cells'] as $cell) {
        $row = $cell['row'];
        if (!isset($rows[$row])) {
          $rows[$row] = [
            'Faktur_Pajak' => '-', 'Nama_Barang' => '-',
            'QTY' => '-', 'Amount' => '-', 'Total_Amount' => '-', '_Total' => '-'
          ];
        }
        $text = (isset($cell['text']) && $cell['text'] !== '') ? $cell['text'] : '-';
        switch (strtolower($cell['label'])) {
          case 'faktur_pajak': $rows[$row]['Faktur_Pajak'] = $text; break;
          case 'nama_barang':  $rows[$row]['Nama_Barang']  = $text; break;
          case 'qty':          $rows[$row]['QTY']          = $text; break;
          case 'amount':       $rows[$row]['Amount']       = stripCurrency($text); break;
          case 'total_amount': $rows[$row]['Total_Amount'] = stripCurrency($text); break;
          case 'total':        $rows[$row]['_Total']       = stripCurrency($text); break;
        }
      }
      ksort($rows); // keep natural top-to-bottom order before stitching

      foreach ($rows as $r) {
        // QTY, Harga, and the line Total must satisfy: Total = QTY x Harga. Each
        // can individually be wrong: QTY is often misread (e.g. 7 -> "1", or blank,
        // or "00"); the line Total may sit in "Total" or "Total_Amount" with the
        // OTHER holding the grand total; and a Total cell can be OCR noise. We
        // reconcile the three instead of trusting any single one:
        //   1) if the QTY cell times Harga matches a Total cell, QTY is right;
        //   2) else derive QTY from whichever Total divides Harga to a clean int;
        //   3) else (both Totals unusable) fall back to QTY cell x Harga.
        $a     = toNumber($r['Amount']);
        $qCell = toNumber($r['QTY']);
        $cands = [];
        if (($v = toNumber($r['Total_Amount'])) !== null) $cands[] = $v;
        if (($v = toNumber($r['_Total']))       !== null) $cands[] = $v;

        $line = null; $qty = null;

        // (1) QTY cell is trustworthy if QTY x Harga matches a Total cell.
        if ($qCell !== null && $qCell != 0 && $a) {
          $target = $qCell * $a;
          foreach ($cands as $c) {
            if (abs($c - $target) <= max(1, $target * 0.01)) { $line = $c; $qty = (int) round($qCell); break; }
          }
        }
        // (2) Otherwise trust Harga + Total: recover QTY from the Total that
        //     divides Harga cleanly (prefer the smallest such = the line, not grand).
        if ($line === null && $a) {
          $best = null;
          foreach ($cands as $c) {
            $d = $c / $a;
            if (round($d) >= 1 && abs($d - round($d)) < 0.02 && ($best === null || $c < $best)) {
              $best = $c; $qty = (int) round($d);
            }
          }
          if ($best !== null) $line = $best;
        }
        // (3) Both Totals unusable (missing/noisy): compute from QTY cell x Harga.
        if ($line === null) {
          if ($qCell !== null && $qCell != 0 && $a) { $qty = (int) round($qCell); $line = $qCell * $a; }
          elseif (!empty($cands))                   { $line = $cands[0]; if ($qCell !== null) $qty = (int) round($qCell); }
          elseif ($qCell !== null)                  { $qty = (int) round($qCell); }
        }

        if ($qty !== null && $qty != 0) $r['QTY'] = (string) $qty;
        $r['Total_Amount'] = ($line !== null) ? number_format($line, 2, '.', ',') : '-';
        unset($r['_Total']);

        $empty = true;
        foreach ($r as $v) { if ($v !== '-' && $v !== '') { $empty = false; break; } }
        if (!$empty) $items[] = $r;
      }
    }
  }
  return $items;
}

/* ---------------------------------------------------------------------------
 * STEP 1 — Read every page into a "page record" (header fields + its items).
 * ------------------------------------------------------------------------- */
$page_records = [];
foreach ($data['result'] as $page) {
  if (!isset($page['prediction'])) continue;
  $p = $page['prediction'];
  $page_records[] = [
    'nomor_nota'         => normalizeNomor(getValue($p, LABEL_NOMOR_NOTA)),
    'npwp_penjual'       => getValue($p, LABEL_NPWP_PENJUAL),
    'nama_penjual'       => getValue($p, LABEL_NAMA_PENJUAL),
    'alamat_penjual'     => getValue($p, LABEL_ALAMAT_PENJUAL),
    'tanggal'            => getValue($p, LABEL_TANGGAL),
    'mata_uang'          => detectCurrency($p),
    'jumlah_harga'       => getValue($p, LABEL_JUMLAH_HARGA),
    'jumlah_ppn'         => getValue($p, LABEL_JUMLAH_PPN),
    'jumlah_keseluruhan' => getValue($p, LABEL_JUMLAH_TOTAL),
    'line_items'         => extractLineItems($p),
  ];
}

/* ---------------------------------------------------------------------------
 * STEP 2 — Group pages into Notas by NOMOR.
 *   - A new, non-blank NOMOR starts a new Nota.
 *   - A blank NOMOR (header missed by OCR) is treated as a continuation of the
 *     current Nota, so multi-page Notas are not accidentally split.
 *   - Header fields fill in from whichever page has them; the per-Nota totals
 *     (which print on the LAST page) overwrite as they appear.
 * ------------------------------------------------------------------------- */
$notas = [];
$cur   = -1;
foreach ($page_records as $pr) {
  $nomor_nota = trim($pr['nomor_nota']);
  $startNew = ($cur < 0) ||
              ($nomor_nota !== '' && $nomor_nota !== '-' && $nomor_nota !== $notas[$cur]['nomor_nota']);

  if ($startNew) {
    $notas[] = [
      'nomor_nota'         => ($nomor_nota !== '' ? $nomor_nota : '-'),
      'npwp_penjual'       => $pr['npwp_penjual'],
      'nama_penjual'       => $pr['nama_penjual'],
      'alamat_penjual'     => $pr['alamat_penjual'],
      'tanggal'            => $pr['tanggal'],
      'mata_uang'          => $pr['mata_uang'],
      'jumlah_harga'       => $pr['jumlah_harga'],
      'jumlah_ppn'         => $pr['jumlah_ppn'],
      'jumlah_keseluruhan' => $pr['jumlah_keseluruhan'],
      'line_items'         => [],
    ];
    $cur = count($notas) - 1;
  } else {
    // continuation page: backfill missing header fields, refresh totals
    foreach (['npwp_penjual','nama_penjual','alamat_penjual','tanggal','mata_uang'] as $k) {
      if (cellBlank($notas[$cur][$k]) && !cellBlank($pr[$k])) $notas[$cur][$k] = $pr[$k];
    }
    foreach (['jumlah_harga','jumlah_ppn','jumlah_keseluruhan'] as $k) {
      if (!cellBlank($pr[$k])) $notas[$cur][$k] = $pr[$k];
    }
  }

  foreach ($pr['line_items'] as $it) $notas[$cur]['line_items'][] = $it;
}

/* ---------------------------------------------------------------------------
 * STEP 3 — Per Nota: stitch page-break splits, forward-fill the Faktur, then
 * drop any row that never became a real line item (blank Nama_Barang). Those
 * leftovers are stranded fakturs with no item, or — on a Nota's totals page —
 * the "ATAS FAKTUR PAJAK NO" list and the JUMLAH totals that the OCR returns as
 * a phantom table. A real line item always has a product name.
 * ------------------------------------------------------------------------- */
foreach ($notas as &$nota) {
  $items = forwardFillFaktur(stitchPageBreaks($nota['line_items']));
  $items = array_values(array_filter($items, function ($r) {
    return !cellBlank($r['Nama_Barang']);
  }));
  $nota['line_items'] = $items;
}
unset($nota);

/* ---------------------------------------------------------------------------
 * Final payload
 * ------------------------------------------------------------------------- */
$result = [
  'count' => count($notas),
  'notas' => $notas,
];

header('Content-Type: application/json');
echo json_encode($result);