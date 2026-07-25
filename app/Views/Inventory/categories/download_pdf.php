<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Categories Report</title>

    <style>
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 11px;
            margin: 18px;
            color: #333;
        }

        /* HEADER */
        .header {
            text-align: center;
            margin-bottom: 8px;
        }

        .logo {
            width: 60px;   /* smaller logo */
            height: auto;
            margin-bottom: 2px;
        }

        .title {
            font-size: 16px;
            font-weight: bold;
            margin-top: 2px;
        }

        .subtitle {
            font-size: 10px;
            color: #666;
            margin-top: 2px;
        }

        /* TABLE WRAPPER */
        .box {
            border: 1px solid #ddd;
            padding: 8px;
            border-radius: 5px;
            margin-top: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #2563eb;
            color: #fff;
            padding: 6px;   /* reduced padding */
            font-size: 11px;
            text-align: left;
        }

        td {
            border-bottom: 1px solid #eee;
            padding: 5px;   /* reduced padding */
            font-size: 11px;
        }

        tr:nth-child(even) {
            background: #f9f9f9;
        }

        /* FOOTER */
        .footer {
            position: fixed;
            bottom: 8px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 9px;
            color: #777;
        }
    </style>
</head>

<body>

<?php
    // LOGO PATH
    $logoPath = FCPATH . 'images/logo.jpeg';
    $logoBase64 = '';

    if (file_exists($logoPath)) {
        $logoBase64 = base64_encode(file_get_contents($logoPath));
    }
?>

<!-- HEADER (LOGO MOVED HIGHER) -->
<div class="header">

    <?php if ($logoBase64): ?>
        <img class="logo" src="data:image/jpeg;base64,<?= $logoBase64 ?>">
    <?php endif; ?>

    <div class="title">Categories Report</div>

    <div class="subtitle">
        Generated on: <?= date('Y-m-d H:i:s') ?>
    </div>

</div>

<!-- TABLE -->
<div class="box">

    <table>
        <thead>
            <tr>
                <th width="10%">ID</th>
                <th width="30%">Category</th>
                <th>Description</th>
            </tr>
        </thead>

        <tbody>
            <?php if (!empty($categories)): ?>
                <?php foreach ($categories as $cat): ?>
                    <tr>
                        <td><?= esc($cat['id']) ?></td>
                        <td><?= esc($cat['name']) ?></td>
                        <td><?= esc($cat['description']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="3" style="text-align:center;">No categories found</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</div>

<!-- FOOTER -->
<div class="footer">
    © <?= date('Y') ?> MGM Inventory Management System. All Rights Reserved.
</div>

</body>
</html>