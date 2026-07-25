<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">

    <style>
        body{
            font-family: DejaVu Sans, sans-serif;
            font-size:12px;
            color:#333;
        }

        .header{
            text-align:center;
            margin-bottom:15px;
        }

        .header h2{
            margin:0;
            color:#1e40af;
        }

        .header p{
            margin:3px 0 0;
            color:#666;
            font-size:11px;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        th{
            background:#1e40af;
            color:white;
            padding:6px;
            font-size:11px;
            text-align:left;
            border:1px solid #d1d5db;
        }

        td{
            padding:4px 6px;
            border:1px solid #d1d5db;
            font-size:11px;
        }

        tbody tr:nth-child(even){
            background:#f8fafc;
        }

        .text-right{
            text-align:right;
        }

        .total-row{
            background:#e0f2fe;
            font-weight:bold;
        }

        .footer{
            margin-top:15px;
            text-align:right;
            font-size:10px;
            color:#777;
        }
    </style>
</head>

<body>

<div class="header">
    <h2>Parts Purchase Report</h2>
    <p>Generated on <?= date('d M Y H:i') ?></p>
</div>

<?php
$totalPurchase = 0;
foreach($reports as $r){
    $totalPurchase += ($r['qty'] * $r['cost_price']);
}
?>

<table>
    <thead>
        <tr>
            <th>Item</th>
            <th>Category</th>
            <th>Supplier</th>
            <th width="60">Qty</th>
            <th width="100">Cost (TSh)</th>
            <th width="120">Total (TSh)</th>
        </tr>
    </thead>

    <tbody>

    <?php foreach($reports as $r): ?>

        <?php $lineTotal = $r['qty'] * $r['cost_price']; ?>

        <tr>
            <td><?= esc($r['item_name']) ?></td>
            <td><?= esc($r['category_name']) ?></td>
            <td><?= esc($r['supplier_name']) ?></td>
            <td class="text-right"><?= number_format($r['qty']) ?></td>
            <td class="text-right"><?= number_format($r['cost_price'], 2) ?></td>
            <td class="text-right"><?= number_format($lineTotal, 2) ?></td>
        </tr>

    <?php endforeach; ?>

        <tr class="total-row">
            <td colspan="5" class="text-right">
                Grand Total
            </td>
            <td class="text-right">
                TSh <?= number_format($totalPurchase, 2) ?>
            </td>
        </tr>

    </tbody>
</table>

<div class="footer">
    Spare Parts Management System
</div>

</body>
</html>