<?php
session_start();
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$email = $_SESSION['email'];

// Set the path to transactions.xml
$transactionsFile = 'data/transactions.xml';

if (!file_exists($transactionsFile)) {
    die("No orders found.");
}

$transactionsXml = simplexml_load_file($transactionsFile);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Order History</title>
    <style>
        /* Reset some default styles */
        * {
            box-sizing: border-box;
        }
        body {
            background-color: #121212;
            color: #e91e63;
            font-family: 'Arial', sans-serif;
            padding: 20px;
            margin: 0;
        }
        h1 {
            margin-bottom: 20px;
            text-shadow: 0 2px 6px rgba(233, 30, 99, 0.7);
            text-align: center;
            font-size: 2.8rem;
        }
        .order {
            background-color: #f48fb1;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 30px;
            color: #3a003a;
            box-shadow: 0 4px 10px rgba(233, 30, 99, 0.3);
            max-width: 900px;
            margin-left: auto;
            margin-right: auto;
        }
        .order h3 {
            margin-top: 0;
            font-size: 1.6rem;
            border-bottom: 2px solid #e91e63;
            padding-bottom: 8px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            font-size: 1rem;
        }
        th, td {
            padding: 12px 15px;
            border: 1px solid #e91e63;
            text-align: left;
        }
        th {
            background-color: #e91e63;
            color: white;
            font-weight: 700;
        }
        tr:nth-child(even) {
            background-color: #fce4ec;
        }
        tr:hover {
            background-color: #f8bbd0;
            cursor: default;
        }
        a {
            display: block; 
            margin: 30px auto 0 auto; 
            padding: 12px 28px;
            border-radius: 10px;
            background-color: #e91e63;
            color: #fff;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 6px 15px rgba(233, 30, 99, 0.5);
            transition: background-color 0.3s ease;
            max-width: 200px;
            text-align: center;
        }
        a:hover {
            background-color: #ff80ab;
        }
        p {
            text-align: center;
            font-size: 1.2rem;
            margin-top: 40px;
        }

        /* Responsive */
        @media (max-width: 600px) {
            .order {
                padding: 15px;
                margin-bottom: 20px;
            }
            th, td {
                padding: 8px 10px;
                font-size: 0.9rem;
            }
            h1 {
                font-size: 2rem;
            }
            .order h3 {
                font-size: 1.3rem;
            }
        }
    </style>
</head>
<body>

<h1>Your Order History</h1>

<?php
$foundOrders = false;

foreach ($transactionsXml->transaction as $transaction) {
    if ((string)$transaction->email === $email) {
        $foundOrders = true;
        echo "<div class='order'>";
        echo "<h3>Order Date: " . htmlspecialchars($transaction->date) . "</h3>";
        echo "<table>";
        echo "<thead><tr><th>Product ID</th><th>Name</th><th>Quantity</th><th>Price (₱)</th></tr></thead><tbody>";

        foreach ($transaction->items->item as $item) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($item['id']) . "</td>";
            echo "<td>" . htmlspecialchars($item->name) . "</td>";
            echo "<td>" . (int)$item->quantity . "</td>";
            echo "<td>" . number_format((float)$item->price, 2) . "</td>";
            echo "</tr>";
        }

        echo "</tbody></table>";

         // Display total price for the order
        if (isset($transaction->total)) {
            echo "<p style='font-weight:bold; margin-top: 15px;'>Total: ₱" . number_format((float)$transaction->total, 2) . "</p>";
        }

        echo "</div>";
    }
}

if (!$foundOrders) {
    echo "<p>You have no orders yet.</p>";
}
?>

<a href="dashboard.php">Back to Dashboard</a>

</body>
</html>
