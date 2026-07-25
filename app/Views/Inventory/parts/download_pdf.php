<!DOCTYPE html>
<html>
<head>
    <title>Parts PDF</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        .header{
            text-align:center;
            margin-bottom:20px;
        }

        .header img{
            width:80px;
            margin-bottom:10px;
        }

        h2{
            margin:0;
        }

        table{
            width:100%;
            border-collapse:collapse;
            margin-top:20px;
        }

        table, th, td{
            border:1px solid #ddd;
        }

        th{
            background:#2563eb;
            color:#fff;
            padding:8px;
            font-size:12px;
        }

        td{
            padding:6px;
            font-size:11px;
        }
    </style>
</head>

<body>

<div class="header">
    <img src="<?= FCPATH . 'images/logo.jpeg' ?>" alt="logo">
    <h2>Spare Parts Inventory</h2>
</div>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Part Name</th>
            <th>Category</th>
            <th>Supplier</th>
            <th>Qty</th>
            <th>Cost</th>
            <th>Selling</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach($parts as $p): ?>
        <tr>
            <td><?= $p['id'] ?></td>
            <td><?= $p['name'] ?></td>
            <td><?= $p['category_name'] ?></td>
            <td><?= $p['supplier_name'] ?></td>
            <td><?= $p['qty'] ?></td>
            <td><?= $p['cost_price'] ?></td>
            <td><?= $p['selling_price'] ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>