<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">

<style>
    body{
        font-family: DejaVu Sans, sans-serif;
        font-size:11px;
        color:#333;
        margin:20px;
    }

    .header{
        text-align:center;
        border-bottom:2px solid #2563eb;
        padding-bottom:10px;
        margin-bottom:15px;
    }

    .logo{
        width:80px;
        height:auto;
        margin-bottom:5px;
    }

    .title{
        font-size:18px;
        font-weight:bold;
        color:#1e40af;
        margin-bottom:2px;
    }

    .subtitle{
        font-size:11px;
        color:#6b7280;
    }

    .info-box{
        background:#f8fafc;
        border:1px solid #dbeafe;
        border-radius:5px;
        padding:10px;
        margin-bottom:15px;
    }

    .info-table{
        width:100%;
        border-collapse:collapse;
    }

    .info-table td{
        border:none;
        padding:3px 0;
        font-size:11px;
    }

    .label{
        font-weight:bold;
        color:#1e40af;
        width:120px;
    }

    table{
        width:100%;
        border-collapse:collapse;
    }

    th{
        background:#1e40af;
        color:#fff;
        border:1px solid #cbd5e1;
        padding:6px;
        font-size:11px;
        text-align:left;
    }

    td{
        border:1px solid #d1d5db;
        padding:4px 6px;
        font-size:10px;
    }

    tbody tr:nth-child(even){
        background:#f8fafc;
    }

    .sn{ width:40px; text-align:center; }
    .qty{ width:70px; text-align:center; }

    .footer{
        margin-top:20px;
        border-top:1px solid #d1d5db;
        padding-top:8px;
        text-align:center;
        font-size:10px;
        color:#6b7280;
    }

    .generated{
        text-align:right;
        font-size:10px;
        color:#6b7280;
        margin-top:5px;
    }
</style>
</head>

<body>

<?php
// ✅ FIX: use FCPATH instead of base_url
$logoPath = FCPATH . 'images/logo.jpeg';
$logoBase64 = '';

if (file_exists($logoPath)) {
    $logoBase64 = base64_encode(file_get_contents($logoPath));
}
?>

<div class="header">

    <?php if ($logoBase64): ?>
        <img class="logo"
             src="data:image/jpeg;base64,<?= $logoBase64 ?>"
             alt="Logo">
    <?php endif; ?>

    <div class="title">MGM PURCHASE ORDER</div>
    <div class="subtitle">Spare Parts Procurement Document</div>

</div>

<!-- PO INFO -->
<div class="info-box">

    <table class="info-table">
        <tr>
            <td class="label">PO Number</td>
            <td>: <?= esc($po['po_number']) ?></td>

            <td class="label">Order Date</td>
            <td>: <?= date('d M Y', strtotime($po['order_date'])) ?></td>
        </tr>

        <tr>
            <td class="label">Supplier</td>
            <td colspan="3">: <?= esc($po['supplier_name']) ?></td>
        </tr>
    </table>

</div>

<!-- ITEMS -->
<table>

    <thead>
        <tr>
            <th class="sn">S/N</th>
            <th>Item</th>
            <th>Category</th>
            <th class="qty">Quantity</th>
        </tr>
    </thead>

    <tbody>

    <?php $sn = 1; ?>
    <?php foreach ($items as $item): ?>
        <tr>
            <td class="sn"><?= $sn++ ?></td>
            <td><?= esc($item['item_name']) ?></td>
            <td><?= esc($item['category_name']) ?></td>
            <td class="qty"><?= number_format($item['qty']) ?></td>
        </tr>
    <?php endforeach; ?>

    </tbody>

</table>

<div class="generated">
    Generated on <?= date('d M Y H:i') ?>
</div>

<div class="footer">
    MGM Spare Parts Management System
</div>

</body>
</html>