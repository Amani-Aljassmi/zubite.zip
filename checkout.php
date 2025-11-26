<?php
session_start();
include_once('include/db_connect.php');

// User must be logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Cart must not be empty
if (!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0) {
    header("Location: cart.php");
    exit();
}

$success_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $user_id = $_SESSION['user_id'];
    $delivery_option = $_POST['delivery_option'];
    $delivery_location = $_POST['delivery_location'];
    $scheduled_time = !empty($_POST['scheduled_time']) ? $_POST['scheduled_time'] : NULL;

    $total_price = 0;
    foreach ($_SESSION['cart'] as $item) {
        $total_price += $item['price'] * $item['quantity'];
    }
    $orderQuery = $conn->prepare("
        INSERT INTO orders (user_id, vendor_id, delivery_option, delivery_location, scheduled_time, total_price)
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    $firstVendor = $conn->query("SELECT vendor_id FROM menu_items WHERE item_id = " . array_key_first($_SESSION['cart']))->fetch_assoc();
    $vendor_id = $firstVendor['vendor_id'];

    $orderQuery->bind_param("iisssd", $user_id, $vendor_id, $delivery_option, $delivery_location, $scheduled_time, $total_price);

    if ($orderQuery->execute()) {

        $order_id = $orderQuery->insert_id;

        foreach ($_SESSION['cart'] as $item) {
            $itemQuery = $conn->prepare("
                INSERT INTO order_items (order_id, item_id, quantity, price)
                VALUES (?, ?, ?, ?)
            ");
            $itemQuery->bind_param("iiid", $order_id, $item['item_id'], $item['quantity'], $item['price']);
            $itemQuery->execute();
        }

        unset($_SESSION['cart']);

        $success_message = "🎉 Your order has been placed successfully! Order ID: <strong>$order_id</strong>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Checkout | ZU Eats</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>

<?php include_once('include/header.php'); ?>

<div class="container mt-5 pt-5">
  <h2 class="fw-bold mb-4">Checkout</h2>

  <?php if ($success_message): ?>
      <div class="alert alert-success text-center">
        <?= $success_message ?>
      </div>

      <div class="text-center mt-4">
        <a href="menu.php" class="btn btn-warning">Order More Food</a>
        <a href="index.php" class="btn btn-secondary">Back to Home</a>
      </div>

  <?php else: ?>

      <!-- Order Summary -->
      <div class="card mb-4">
        <div class="card-header bg-dark text-white">Order Summary</div>
        <div class="card-body">

          <table class="table">
            <thead>
              <tr>
                <th>Item</th>
                <th>Qty</th>
                <th>Subtotal (AED)</th>
              </tr>
            </thead>
            <tbody>

            <?php
            $total = 0;
            foreach ($_SESSION['cart'] as $item):
                $subtotal = $item['price'] * $item['quantity'];
                $total += $subtotal;
            ?>
              <tr>
                <td><?= htmlspecialchars($item['name']) ?></td>
                <td><?= $item['quantity'] ?></td>
                <td><?= number_format($subtotal, 2) ?></td>
              </tr>
            <?php endforeach; ?>

            </tbody>
          </table>

          <h4 class="text-end">Total: <strong>AED <?= number_format($total, 2) ?></strong></h4>
        </div>
      </div>

      <!-- Checkout Form -->
      <div class="card">
        <div class="card-header bg-warning fw-bold">Delivery Details</div>
        <div class="card-body">

          <form method="POST">

            <div class="mb-3">
              <label class="form-label">Delivery Option</label>
              <select name="delivery_option" class="form-select" required>
                <option value="Pickup">Pickup</option>
                <option value="Delivery">Delivery</option>
                <option value="Schedule">Schedule Order</option>
              </select>
            </div>

            <div class="mb-3">
              <label class="form-label">Delivery Location (Optional)</label>
              <input type="text" name="delivery_location" class="form-control" placeholder="Example: Library, C Building, etc.">
            </div>

            <div class="mb-3">
              <label class="form-label">Scheduled Time (Optional)</label>
              <input type="datetime-local" name="scheduled_time" class="form-control">
            </div>

            <button type="submit" class="btn btn-success w-100">Place Order</button>

          </form>

        </div>
      </div>

  <?php endif; ?>

</div>

<?php include_once('include/footer.php'); ?>

</body>
</html>
