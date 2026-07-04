<?php
// upload_spk.php

$api_key  = '0c4217c0-fb06-11ef-a54d-f624ed959f17'; // replace with your real key
$model_id = '100b5fac-7dd8-4dfe-8e28-755c06c17702'; // your new model id

if (!isset($_FILES['spk_file']) || $_FILES['spk_file']['error'] !== UPLOAD_ERR_OK) {
  http_response_code(400);
  echo json_encode(['error' => 'File upload failed']);
  exit;
}

$temp_path = $_FILES['spk_file']['tmp_name'];

// Send file to Nanonets API
$curl = curl_init();
curl_setopt_array($curl, [
  CURLOPT_URL => "https://app.nanonets.com/api/v2/OCR/Model/$model_id/LabelFile/",
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_POST => true,
  CURLOPT_USERPWD => "$api_key:",
  CURLOPT_POSTFIELDS => [
    'file' => new CURLFile($temp_path)
  ]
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

// Helper: fetch a field value by label (case-insensitive)
function getValue($predictions, $label) {
  foreach ($predictions as $field) {
    if (isset($field['label']) && strtolower($field['label']) === strtolower($label)) {
      return $field['ocr_text'] ?? '-';
    }
  }
  return '-';
}

// Helper: is a single cell value blank? ('-', '', or whitespace)
function cellBlank($v) {
  $v = trim((string)$v);
  return $v === '' || $v === '-';
}

// Helper: row has a Faktur but no item data (the "top half" left at the bottom of a page)
function isFakturOnly($r) {
  if (cellBlank($r['Faktur_Pajak'])) return false;
  foreach (['Nama_Barang', 'QTY', 'Amount', 'Total_Amount'] as $k) {
    if (!cellBlank($r[$k])) return false;
  }
  return true;
}

// Helper: row has item data but no Faktur (the "bottom half" carried to the top of the next page)
function isItemOnly($r) {
  if (!cellBlank($r['Faktur_Pajak'])) return false;
  foreach (['Nama_Barang', 'QTY', 'Amount', 'Total_Amount'] as $k) {
    if (!cellBlank($r[$k])) return true;
  }
  return false;
}

$all_predictions = [];
$line_items      = [];

foreach ($data['result'] as $page) {
  if (!isset($page['prediction'])) continue;

  $predictions     = $page['prediction'];
  $all_predictions = array_merge($all_predictions, $predictions);

  // New model table columns:
  //   Faktur_Pajak | Nama_Barang | QTY | Amount | Total
  foreach ($predictions as $field) {
    if (strtolower($field['type']) === 'table' && isset($field['cells'])) {
      $rows = [];
      foreach ($field['cells'] as $cell) {
        $row = $cell['row'];
        if (!isset($rows[$row])) {
          $rows[$row] = [
            'Faktur_Pajak' => '-',
            'Nama_Barang'  => '-',
            'QTY'          => '-',
            'Amount'       => '-',
            'Total_Amount'        => '-'
          ];
        }

        $text = (isset($cell['text']) && $cell['text'] !== '') ? $cell['text'] : '-';

        switch (strtolower($cell['label'])) {
          case 'faktur_pajak':
            $rows[$row]['Faktur_Pajak'] = $text;
            break;
          case 'nama_barang':
            $rows[$row]['Nama_Barang'] = $text;
            break;
          case 'qty':
            $rows[$row]['QTY'] = $text;
            break;
          case 'amount':
            $rows[$row]['Amount'] = $text;
            break;
          case 'total_amount':
            $rows[$row]['Total_Amount'] = $text;
            break;
        }
      }

      // Preserve row order within the table, then skip entirely empty rows.
      // ksort keeps Nanonets' row indices in their natural top-to-bottom order so
      // the last row of this page stays adjacent to the first row of the next page.
      ksort($rows);
      foreach ($rows as $r) {
        $isEmpty = true;
        foreach ($r as $v) {
          if ($v !== '-' && $v !== '') { $isEmpty = false; break; }
        }
        if (!$isEmpty) $line_items[] = $r;
      }
    }
  }
}

/*
 * ---- Cross-page stitching --------------------------------------------------
 * Nanonets returns one table prediction PER PAGE. When a line item straddles a
 * page break, its Faktur Pajak number can be left at the bottom of page N's
 * table (a Faktur-only row) while its Nama Barang / QTY / Amount / Total land at
 * the top of page N+1's table (an item-only row). Because we appended pages in
 * order, those two halves are always neighbours in $line_items, so we walk the
 * list and merge each complementary pair back into one complete row.
 */
$stitched = [];
$count    = count($line_items);
$i        = 0;
while ($i < $count) {
  $cur = $line_items[$i];

  // Case A: Faktur on top (page N) + item below (page N+1)  -> normal split
  if (isFakturOnly($cur) && $i + 1 < $count && isItemOnly($line_items[$i + 1])) {
    $next = $line_items[$i + 1];
    $next['Faktur_Pajak'] = $cur['Faktur_Pajak'];
    $stitched[] = $next;
    $i += 2;
    continue;
  }

  // Case B: item on top + Faktur below  -> reversed split (defensive)
  if (isItemOnly($cur) && $i + 1 < $count && isFakturOnly($line_items[$i + 1])) {
    $cur['Faktur_Pajak'] = $line_items[$i + 1]['Faktur_Pajak'];
    $stitched[] = $cur;
    $i += 2;
    continue;
  }

  $stitched[] = $cur;
  $i++;
}
$line_items = $stitched;
// ---------------------------------------------------------------------------

// Final payload. NPWP_Penjual is always present; Nama_Penjual / Alamat_Penjual
// fall back to '-' automatically if the model does not emit those labels.
$result = [
  'npwp_penjual'   => getValue($all_predictions, 'NPWP_Penjual'),
  'nama_penjual'   => getValue($all_predictions, 'Nama_Penjual'),
  'alamat_penjual' => getValue($all_predictions, 'Alamat_Penjual'),
  'line_items'     => $line_items
];

header('Content-Type: application/json');
echo json_encode($result);