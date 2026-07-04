<?php
require 'connect.php';

$invNo = $_GET['invoice_number'] ?? '';
if (!$invNo) {
  echo "<p class='text-danger'>Invalid request.</p>";
  exit;
}

$sql = "SELECT doc_type, doc_path, uploaded_at 
        FROM tr_invoice_documents 
        WHERE invoice_number = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("s", $invNo);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
  echo "<p class='text-danger'>No documents uploaded.</p>";
} else {
  echo "<table class='table table-sm table-bordered'>
          <thead>
            <tr>
              <th>Type</th>
              <th>Uploaded At</th>
              <th>File</th>
            </tr>
          </thead>
          <tbody>";
  while ($row = $res->fetch_assoc()) {
    $link = htmlspecialchars($row['doc_path']);
    echo "<tr>
            <td>".htmlspecialchars($row['doc_type'])."</td>
            <td>".htmlspecialchars($row['uploaded_at'])."</td>
            <td><a href='$link' target='_blank'><i class='fas fa-file-alt'></i> View</a></td>
          </tr>";
  }
  echo "</tbody></table>";
}