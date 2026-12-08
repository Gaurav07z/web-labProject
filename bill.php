<?php
require_once "config/functions.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if (!$id) exit("Invalid bill.");

$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->execute([$id]);
$order = $stmt->fetch();
if (!$order) exit("Order not found.");

// Protect invoices: logged-in customers can view only their own orders;
// guest customers can view the invoice created in their current session.
$isOwner = !empty($_SESSION["user_id"]) && (int)$order["user_id"] === (int)$_SESSION["user_id"];
$isGuestOrder = empty($order["user_id"]) && isset($_SESSION["last_order_id"]) && (int)$_SESSION["last_order_id"] === $id;
if (!$isOwner && !$isGuestOrder) {
    http_response_code(403);
    exit("You are not authorized to view this invoice.");
}

$itemStmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
$itemStmt->execute([$id]);

$items = $itemStmt->fetchAll();

if (!$items) {
    exit("No items found for this order.");
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GoodOne | Bill <?= h($order["order_number"]) ?></title>
    <link rel="stylesheet" href="style.css">
    <style>
        .bill-wrap {
            max-width: 850px;
            margin: 50px auto;
            padding: 35px;
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 12px;
            color: #111
        }

        .bill-head {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            align-items: center;
            border-bottom: 2px solid #111;
            padding-bottom: 20px
        }

        .bill-head img {
            width: 150px
        }

        .bill-table {
            width: 100%;
            border-collapse: collapse;
            margin: 25px 0
        }

        .bill-table th,
        .bill-table td {
            padding: 13px;
            border-bottom: 1px solid #ddd;
            text-align: left
        }

        .bill-total {
            margin-left: auto;
            max-width: 300px
        }

        .bill-total div {
            display: flex;
            justify-content: space-between;
            padding: 9px
        }

        .print-btn {
            display: inline-block;
            margin-top: 22px;
            padding: 13px 24px;
            background: #c8f85b;
            color: #111;
            border: 0;
            border-radius: 25px;
            font-weight: bold;
            cursor: pointer
        }

        @media print {

            nav,
            footer,
            .print-btn {
                display: none !important
            }

            .bill-wrap {
                margin: 0;
                border: 0;
                max-width: none
            }
        }
    </style>
</head>

<body>
    <div class="bill-wrap">
        <div class="bill-head">
            <div><img src="images/logo.png" alt="GoodOne">
                <h1>INVOICE</h1>
                <p>Order: <?= h($order["order_number"]) ?></p>
                <p>Date: <?= h($order["created_at"]) ?></p>
            </div>
            <div><strong>GOODONE</strong>
                <p>Customer: <?= h($order["customer_name"]) ?></p>
                <p><?= h($order["email"]) ?></p>
                <p><?= h($order["phone"]) ?></p>
                <p><?= h($order["address"]) ?>, <?= h($order["city"]) ?> - <?= h($order["pin"]) ?></p>
            </div>
        </div>
        <table class="bill-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Qty</th>
                    <th>Amount</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?><tr>
                        <td><?= h($item["product_name"]) ?></td>
                        <td>₹<?= number_format((float)$item["unit_price"], 2) ?></td>
                        <td><?= (int)$item["quantity"] ?></td>
                        <td>₹<?= number_format((float)$item["line_total"], 2) ?></td>
                    </tr><?php endforeach; ?>
            </tbody>
        </table>
        <div class="bill-total">
            <div><span>Subtotal</span><strong>₹<?= number_format((float)$order["subtotal"], 2) ?></strong></div>
            <div>
                <span>Delivery</span>
                <strong>
                    <?= (float)$order["delivery"] > 0
                        ? "₹" . number_format((float)$order["delivery"], 2)
                        : "FREE" ?>
                </strong>
            </div>
            <div><span>Total</span><strong>₹<?= number_format((float)$order["total"], 2) ?></strong></div>
            <div>
                <span>Payment</span>
                <strong><?= h(strtoupper($order["payment_method"])) ?></strong>
            </div>
            <div><span>Status</span><strong><?= h($order["status"]) ?></strong></div>
        </div>
        <p>Thank you for shopping with GoodOne!</p><button class="print-btn" onclick="window.print()">PRINT / SAVE AS PDF</button>
    </div>
    
</body>

</html>