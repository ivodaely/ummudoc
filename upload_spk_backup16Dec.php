<?php
// upload_spk.php

$api_key  = '0c4217c0-fb06-11ef-a54d-f624ed959f17'; // replace with your real key
$model_id = '2ba75440-2f15-4b5d-a7da-10390f30e9b5'; // replace with your real model id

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

// Helper to fetch field values
function getValue($predictions, $label) {
  foreach ($predictions as $field) {
    if (strtolower($field['label']) === strtolower($label)) {
      return $field['ocr_text'];
    }
  }
  return '-';
}

// Collect values from all pages
$all_predictions = [];
$line_items = [];

foreach ($data['result'] as $page) {
  if (!isset($page['prediction'])) continue;

  $predictions = $page['prediction'];
  $all_predictions = array_merge($all_predictions, $predictions);

  // Extract tables per page
  foreach ($predictions as $field) {
    if (strtolower($field['type']) === 'table' && isset($field['cells'])) {
      $rows = [];
      foreach ($field['cells'] as $cell) {
        $row = $cell['row'];
        if (!isset($rows[$row])) {
          $rows[$row] = [
            'Description' => '-',
            'Quantity'    => '-',
            'PO_Number'   => '-',
            'Amount'      => '-'
          ];
        }

        switch (strtolower($cell['label'])) {
          case 'description':
            $rows[$row]['Description'] = $cell['text'] ?? '-';
            break;
          case 'quantity':
            $rows[$row]['Quantity'] = $cell['text'] ?? '-';
            break;
          case 'po_number':
            $rows[$row]['PO_Number'] = $cell['text'] ?? '-';
            break;
          case 'line_amount':
            $rows[$row]['Amount'] = $cell['text'] ?? '-';
            break;
        }
      }
      foreach ($rows as $r) {
        $line_items[] = $r;
      }
    }
  }
}

// Build final response
$result = [
  'buyer_address'        => getValue($all_predictions, 'buyer_address'),
  'buyer_name'           => getValue($all_predictions, 'buyer_name'),
  'Currency'             => getValue($all_predictions, 'Currency'),
  'DO_number'            => getValue($all_predictions, 'DO_number'),
  'invoice_date'         => getValue($all_predictions, 'invoice_date'),
  'invoice_number'       => getValue($all_predictions, 'invoice_number'),
  'Payment_Terms'        => getValue($all_predictions, 'Payment_Terms'),
  'seller_address'       => getValue($all_predictions, 'seller_address'),
  'vendor_name'          => getValue($all_predictions, 'vendor_name'),
  'seller_phone'         => getValue($all_predictions, 'seller_phone'),
  'sub_amount'           => getValue($all_predictions, 'sub_amount'),
  'tax_amount'           => getValue($all_predictions, 'tax_amount'),
  'total_amount'         => getValue($all_predictions, 'total_amount'),
  'total_discount'       => getValue($all_predictions, 'total_discount'),
  'Total_QuantityUOM'    => getValue($all_predictions, 'Total_QuantityUOM'),
  'Total_Tax_Percentage' => getValue($all_predictions, 'Total_Tax_Percentage'),
  'Bank_payment'         => getValue($all_predictions, 'Bank_payment'),
  'Payment_Due_Date'     => getValue($all_predictions, 'Payment_Due_Date'),

  // merged line_items across all pages
  'line_items'           => $line_items
];

// Final JSON output
header('Content-Type: application/json');
echo json_encode($result);