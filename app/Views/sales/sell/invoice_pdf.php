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

    /* HEADER */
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

    /* INFO BOX */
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

    /* ITEMS TABLE */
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

    .sn{
        width:40px;
        text-align:center;
    }

    .qty{
        width:70px;
        text-align:center;
    }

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

    .totals{
        margin-top:10px;
        text-align:right;
    }

    .totals-box{
        display:inline-block;
        min-width:250px;
    }

    .totals-box table{
        width:100%;
        border:none;
    }

    .totals-box td{
        border:none;
        padding:3px;
    }

    .grand{
        font-weight:bold;
        font-size:12px;
        color:#1e40af;
    }
</style>
</head>

<body>

<?php
// ================= LOGO SAFE FOR PDF =================
$logoPath = FCPATH . 'images/logo.jpeg';
$logoBase64 = '';

if (file_exists($logoPath)) {
    $logoBase64 = base64_encode(file_get_contents($logoPath));
}
?>

<!-- HEADER -->
<div class="header">

    <?php if ($logoBase64): ?>
        <img class="logo"
             src="data:image/jpeg;base64,<?= $logoBase64 ?>">
    <?php endif; ?>

    <div class="title">MGM SALES INVOICE</div>
    <div class="subtitle">Sales & Inventory Management System</div>

</div>

<!-- INVOICE INFO -->
<div class="info-box">

    <table class="info-table">

        <tr>
            <td class="label">Invoice No</td>
            <td>: INV-<?= str_pad($sale['id'], 5, '0', STR_PAD_LEFT) ?></td>

            <td class="label">Date</td>
            <td>: <?= date('d M Y', strtotime($sale['created_at'])) ?></td>
        </tr>

        <tr>
            <td class="label">Customer</td>
            <td colspan="3">: <?= esc($sale['customer_name'] ?? '-') ?></td>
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
            <th class="qty">Qty</th>
            <th>Price</th>
            <th>Total</th>
        </tr>
    </thead>

    <tbody>

        <?php $sn = 1; $grand = 0; ?>

        <?php foreach ($items as $item): ?>
            <?php $grand += $item['total']; ?>

            <tr>
                <td class="sn"><?= $sn++ ?></td>

                <td><?= esc($item['item_name'] ?? 'Unknown Item') ?></td>

                <td><?= esc($item['category_name'] ?? '-') ?></td>

                <td class="qty"><?= esc($item['qty']) ?></td>

                <td>Ts <?= number_format($item['price'], 2) ?></td>

                <td>Ts <?= number_format($item['total'], 2) ?></td>
            </tr>

        <?php endforeach; ?>

    </tbody>

</table>

<!-- TOTALS -->
<div class="totals">
    <div class="totals-box">

        <table>
            <tr>
                <td>Subtotal:</td>
                <td>Ts <?= number_format($grand, 2) ?></td>
            </tr>

            <?php if (!empty($sale['vat'])): ?>
            <tr>
                <td>VAT (<?= $sale['vat'] ?>%):</td>
                <td>Ts <?= number_format(($grand * $sale['vat']) / 100, 2) ?></td>
            </tr>
            <?php endif; ?>

            <?php if (!empty($sale['transport_cost'])): ?>
            <tr>
                <td>Transport:</td>
                <td>Ts <?= number_format($sale['transport_cost'], 2) ?></td>
            </tr>
            <?php endif; ?>

            <tr class="grand">
                <td>Grand Total:</td>
                <td>
                    Ts <?= number_format(
                        $grand +
                        ($sale['transport_cost'] ?? 0) +
                        (($grand * ($sale['vat'] ?? 0)) / 100),
                    2) ?>
                </td>
            </tr>

        </table>

    </div>
</div>

<!-- FOOTER -->
<div class="generated">
    Generated on <?= date('d M Y H:i') ?>
</div>

<div class="footer">
    © <?= date('Y') ?> MGM Inventory System. All Rights Reserved.
</div>

</body>
</html>