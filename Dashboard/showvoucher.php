<?php
include 'connect.php';

$id = $_GET['id'] ?? 0;

// Fetch voucher header
$query = $con->query("SELECT * FROM vouchers WHERE id = $id");
$data = $query->fetch_assoc();
if (!$data) {
    die("Voucher not found.");
}

// Fetch details
$details = $con->query("SELECT * FROM voucher_details WHERE voucher_id = $id");

// Fetch approval info
$approval = $con->query("SELECT a.reviewer_id, b.nama, b.role 
                         FROM voucher_approval a 
                         INNER JOIN db_pekerja b ON a.reviewer_id = b.nomor 
                         WHERE a.voucherid = $id");
$approver = $approval->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Voucher Document</title>
    <link href="https://fonts.googleapis.com/css2?family=Caveat&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            width: 100%;
            max-width: 840px;
            margin: 0 auto;
            padding: 30px;
        }
        .title {
            font-size: 20px;
            font-weight: bold;
        }
        .info {
            text-align: right;
            margin-top: -40px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
        }
        th, td {
            border: 1px solid black;
            padding: 6px;
        }
        th {
            background: #eee;
        }
        .signature {
            text-align: right;
            margin-top: 60px;
        }
        .signature-box {
            width: 200px;
            height: 80px;
            border: 1px dashed #ccc;
            margin: 10px 0 20px auto;
        }
    </style>
</head>
<body>

<p style="font-size:12px; border: 1px solid black; width: 180px; padding: 4px;">FM.ACT.FIN-25</p>

<div class="title">PT Nusa Toyotetsu<br>Bukti Pengeluaran Bank</div>

<div class="info">
    Tgl: <?= htmlspecialchars(date('d M Y', strtotime($data['tanggal']))) ?><br>
    B.B.K No: <?= htmlspecialchars($data['bbk_no']) ?>
</div>

<hr style="border: 2px solid red; margin: 30px 0 15px;">

<p><strong>Dibayarkan kepada:</strong> <?= htmlspecialchars($data['user_id']) ?></p>
<p><strong>Untuk Pembayaran:</strong> <?= htmlspecialchars($data['doc_type']) ?></p>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Account</th>
            <th>Keterangan</th>
            <th>Bank Info</th>
            <th>Jumlah</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        $no = 1; $total = 0;
        while ($row = $details->fetch_assoc()):
            $total += $row['jumlah'];
        ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['account_no']) ?></td>
            <td><?= htmlspecialchars($row['keterangan']) ?></td>
            <td><?= htmlspecialchars($row['bank_info']) ?></td>
            <td><?= number_format($row['jumlah'], 2) ?></td>
        </tr>
        <?php endwhile; ?>
        <tr>
            <td colspan="4" align="right"><strong>Total</strong></td>
            <td><strong><?= number_format($total, 2) ?></strong></td>
        </tr>
    </tbody>
</table>
<br><br>
<table style="width: 100%; text-align: center; margin-top: 40px; border: none;">
  <tr>
    <td>Pembukuan</td>
    <td>Bag. yg bersangkutan</td>
    <td>Bag. Keuangan</td>
    <td>Pimpinan</td>
    <td>Penerima</td>
  </tr>
  <tr style="height: 80px;">
    <td></td>
    <td></td>
    <td></td>
    <td>
      <?php if ($approver): ?>
        <div style="font-family: 'Caveat', cursive; font-size: 24px;"><?= $approver['reviewer_id'] ?></div>
      <?php endif; ?>
    </td>
    <td></td>
  </tr>
  <tr>
    <td></td>
    <td></td>
    <td></td>
    <td><?= $approver['nama'] ?? '' ?><br><?= $approver['role'] ?? '' ?></td>
    <td></td>
  </tr>
</table>

<p style="text-align: center; font-style: italic; margin-top: 20px;">Bukti harap dilampirkan</p>
<?php if ($approver): ?>
<div class="signature">
    <p><strong>Approved by,</strong></p>
    <div class="signature-box">
        <span style="font-family: 'Caveat', cursive; font-size: 24px;"><?= $approver['reviewer_id'] ?></span>
    </div>
    <p style="margin: 0;"><?= $approver['nama'] ?></p>
    <p style="margin: 0;"><?= $approver['role'] ?></p>
</div>
<?php endif; ?>

</body>
</html>