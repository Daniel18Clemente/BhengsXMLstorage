<?php
$xmlFile = 'data/transactions.xml';

if (!file_exists($xmlFile)) {
    echo "<p>Transactions file not found.</p>";
    exit;
}

$transactions = simplexml_load_file($xmlFile);
$totalOverall = 0;
$reportDate = date("F d, Y");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>BHENGS Sales Report</title>
    <style>
        body {
            font-family: 'Georgia', serif;
            color: #000;
            background: #fff;
            margin: 40px;
            padding-bottom: 80px;
        }

        header {
            text-align: center;
            margin-bottom: 40px;
        }

        header h1 {
            font-size: 2.2em;
            margin: 0;
            letter-spacing: 1px;
        }

        header p {
            font-size: 0.95em;
            margin: 4px 0;
        }

        .section-title {
            font-size: 1.4em;
            font-weight: bold;
            border-bottom: 2px solid #000;
            padding-bottom: 6px;
            margin-bottom: 20px;
        }

        .no-print {
            text-align: right;
            margin-top: -25px;
            margin-bottom: 25px;
        }

        .no-print button {
            padding: 8px 14px;
            font-size: 0.95em;
            background: #333;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
            font-size: 0.96em;
        }

        th, td {
            border: 1px solid #444;
            padding: 10px 12px;
            vertical-align: top;
            text-align: left;
        }

        th {
            background: #f0f0f0;
            font-weight: bold;
        }

        ul {
            padding-left: 20px;
            margin: 0;
        }

        .total-overall {
            font-size: 1.1em;
            font-weight: bold;
            text-align: right;
            padding: 12px;
            border-top: 2px solid #000;
        }

        .signature-block {
            margin-top: 60px;
            display: flex;
            justify-content: space-between;
            font-size: 0.95em;
        }

        .signature {
            border-top: 1px solid #000;
            width: 200px;
            text-align: center;
            padding-top: 5px;
        }

        footer {
            position: fixed;
            bottom: 20px;
            left: 40px;
            right: 40px;
            text-align: center;
            font-size: 0.75em;
            color: #666;
        }

        @media print {
            .no-print {
                display: none;
            }
            footer {
                position: fixed;
                bottom: 0;
            }
        }
    </style>
</head>
<body>

<header>
    <img src="data/img/bhengs_logo.png" alt="Bhengs Logo" style="max-height: 100px; margin-bottom: 10px;">
    <h1>BHENGS STORE</h1>
    <p>123 Barangay Street, Metro City, PH</p>
    <p><strong>Sales Report</strong> as of <?= $reportDate ?></p>
</header>


<p class="section-title">All Transactions</p>

<div class="no-print">
    <button onclick="window.print()">🖨️ Print Report</button>
</div>

<table>
    <thead>
        <tr>
            <th>Transaction ID</th>
            <th>Email</th>
            <th>Date</th>
            <th>Items Purchased</th>
            <th>Total (₱)</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($transactions->transaction as $txn): ?>
        <tr>
            <td><?= htmlspecialchars($txn['id']) ?></td>
            <td><?= htmlspecialchars($txn->email) ?></td>
            <td><?= htmlspecialchars($txn->date) ?></td>
            <td>
                <ul>
                    <?php foreach ($txn->items->item as $item): ?>
                        <li><?= htmlspecialchars($item->name) ?> (Qty: <?= $item->quantity ?>, ₱<?= number_format((float)$item->price, 2) ?>)</li>
                    <?php endforeach; ?>
                </ul>
            </td>
            <td>₱<?= number_format((float)$txn->total, 2) ?></td>
        </tr>
        <?php $totalOverall += (float)$txn->total; ?>
    <?php endforeach; ?>
    </tbody>
</table>

<div class="total-overall">
    Total Overall Revenue: ₱<?= number_format($totalOverall, 2) ?>
</div>

<div class="signature-block">
    <div class="signature">Prepared by</div>
    <div class="signature">Approved by</div>
</div>

<footer>
    &copy; <?= date("Y") ?> Bhengs Store · Sales Report Generated on <?= $reportDate ?>
</footer>

</body>
</html>
