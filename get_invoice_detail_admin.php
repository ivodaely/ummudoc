<?php
require 'connect.php';

$invNo = $_GET['invoice_number'] ?? '';
$invNo = $con->real_escape_string($invNo);

$sql = "
    SELECT po_number, item_description, price
    FROM tr_invoice_detail
    WHERE invoice_number = '$invNo'
";
$res = $con->query($sql);

if ($res && $res->num_rows > 0) {
    echo '<div class="table-responsive">';
    echo '<table class="table table-bordered table-striped">';
    echo '<thead class="table-dark">
            <tr>
                <th>PO Number</th>
                <th>Item Description</th>
                <th>Price</th>
            </tr>
          </thead><tbody>';
    
    while ($row = $res->fetch_assoc()) {
        echo '<tr>';
        echo '<td>' . htmlspecialchars($row['po_number']) . '</td>';
        echo '<td>' . htmlspecialchars($row['item_description']) . '</td>';
        echo '<td>' . number_format((float)$row['price'], 2) . '</td>';
        echo '</tr>';
    }

    echo '</tbody></table>';
    echo '</div>';
} else {
    echo '<div class="alert alert-warning">No details found for this invoice.</div>';
}