<?php
session_start();
require_once 'includes/db.php';

// Перевірка, що користувач авторизований і є адміністратором
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

// Якщо надіслано форму для зміни статусу
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'], $_POST['status'])) {
    $orderId = (int)$_POST['order_id'];
    $status = $_POST['status'];
    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->execute([$status, $orderId]);
    $_SESSION['message'] = "Status updated successfully.";
    header("Location: admin_orders.php");
    exit;
}

// Отримати всі замовлення з бази даних
$stmt = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC");
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>All Orders (Admin)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            padding: 30px;
            background-color: #f7f7f7;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2 class="mb-4">All Orders</h2>
        <a href="services.php" class="btn btn-dark mb-3">&larr; Back to Services</a>

        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-success">
                <?= $_SESSION['message'] ?>
            </div>
            <?php unset($_SESSION['message']); ?>
        <?php endif; ?>

        <?php foreach ($orders as $order): ?>

            <!-- Get the list of products for each order -->
            <?php
            $orderId = $order['id'];
            $stmtItems = $pdo->prepare("
    SELECT s.title AS product_name, oi.quantity, oi.price
    FROM order_items oi
    JOIN services s ON s.id = oi.service_id
    WHERE oi.order_id = ?
");
            $stmtItems->execute([$orderId]);
            $items = $stmtItems->fetchAll(PDO::FETCH_ASSOC);
            ?>

            <div class="card mb-3">
                <div class="card-body">


                    <h5 class="card-title">Order #<?= $order['id'] ?></h5>
                    <p class="card-text">
                        <strong>Date:</strong> <?= $order['created_at'] ?><br>
                        <strong>Name:</strong> <?= htmlspecialchars($order['customer_name']) ?><br>
                        <strong>Email:</strong> <?= htmlspecialchars($order['customer_email']) ?><br>
                        <strong>Total:</strong> <?= number_format($order['total'], 2) ?> ₴
                    </p>

                    <form method="POST" class="d-flex align-items-center gap-3">
                        <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                        <label class="me-2">Status:</label>
                        <select name="status" class="form-select w-auto">
                            <?php foreach (["pending", "processing", "delivered"] as $status): ?>
                                <option value="<?= $status ?>" <?= ($order['status'] === $status ? 'selected' : '') ?>>
                                    <?= ucfirst($status) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn btn-outline-primary btn-sm">Update</button>
                    </form>
                    <?php if (!empty($items)): ?>
                        <ul class="mt-3">
                            <?php foreach ($items as $item): ?>
                                <li>
                                    <?= htmlspecialchars($item['product_name']) ?> (x<?= $item['quantity'] ?>)
                                    — <?= number_format($item['price'], 2) ?> ₴ each
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</body>

</html>