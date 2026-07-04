<?php
// upload_spk.php

$api_key = '8be25e1c-4d8f-11f0-a3a0-3ab54dc3e285'; // replace with your real key
$model_id = '82361b19-7d74-44ab-9a65-b8fd3546f325'; // replace with your real model id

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

// Decode API response
$data = json_decode($response, true);

if (!$data || !isset($data['result'][0]['prediction'])) {
  http_response_code(500);
  echo json_encode(['error' => 'Invalid JSON from API']);
  exit;
}

$predictions = $data['result'][0]['prediction'];

// helper to fetch simple values
function getValue($predictions, $label) {
  foreach ($predictions as $field) {
    if (strtolower($field['label']) === strtolower($label)) {
      return $field['ocr_text'];
    }
  }
  return '-';
}

// ✅ Extract line_items (tables)
$line_items = [];
foreach ($predictions as $field) {
  if (strtolower($field['type']) === 'table' && isset($field['cells'])) {
    $rows = [];
    foreach ($field['cells'] as $cell) {
      $row = $cell['row'];
      if (!isset($rows[$row])) {
        $rows[$row] = [
          'Description' => '-',
          'Quantity'    => '-',
          'Unit_Price'  => '-',
          'Line_Amount' => '-',
          'Discount'    => '-'
        ];
      }
      $label = $cell['label'];
      $rows[$row][$label] = $cell['text'] ?? '-';
    }
    // Push rows in order
    foreach ($rows as $r) {
      $line_items[] = $r;
    }
  }
}

// ✅ Build final response
$result = [
  'buyer_address' => getValue($predictions, 'buyer_address'),
  'buyer_name' => getValue($predictions, 'buyer_name'),
  'Currency' => getValue($predictions, 'Currency'),
  'DO_number' => getValue($predictions, 'DO_number'),
  'invoice_date' => getValue($predictions, 'invoice_date'),
  'invoice_number' => getValue($predictions, 'invoice_number'),
  'Payment_Terms' => getValue($predictions, 'Payment_Terms'),
  'seller_address' => getValue($predictions, 'seller_address'),
  'seller_name' => getValue($predictions, 'seller_name'),
  'seller_phone' => getValue($predictions, 'seller_phone'),
  'sub_amount' => getValue($predictions, 'sub_amount'),
  'tax_amount' => getValue($predictions, 'tax_amount'),
  'total_amount' => getValue($predictions, 'total_amount'),
  'total_discount' => getValue($predictions, 'total_discount'),
  'Total_QuantityUOM' => getValue($predictions, 'Total_QuantityUOM'),
  'Total_Tax_Percentage' => getValue($predictions, 'Total_Tax_Percentage'),
  'Bank_payment' => getValue($predictions, 'Bank_payment'),
  'Payment_Due_Date' => getValue($predictions, 'Payment_Due_Date'),

  // 👉 Add line_items array
  'line_items' => $line_items
];

// Final JSON output
header('Content-Type: application/json');
echo json_encode($result);