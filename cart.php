<?php
session_start();
include_once('include/db_connect.php');

// User must be logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['remove'])) {
    $id = intval($_GET['remove']);
    if (isset($_SESSION['cart'][$id])) {
        unset($_SESSION['cart'][$id]);
    }
    header("Location: cart.php");
    exit();
}

if (isset($_GET['change_qty'])) {
    $id = intval($_GET['change_qty']);
    $action = $_GET['action'];

    if (isset($_SESSION['cart'][$id])) {
        if ($action == "plus") {
            $_SESSION['cart'][$id]['quantity'] += 1;
        } elseif ($action == "minus") {
            $_SESSION['cart'][$id]['quantity'] -= 1;

            // If quantity reaches 0 → remove item
            if ($_SESSION['cart'][$id]['quantity'] <= 0) {
                unset($_SESSION['cart'][$id]);
            }
        }
    }
    header("Location: cart.php");
    exit();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Your Cart | ZU Eats</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>

<?php include_once('include/header.php'); ?>

<div class="container mt-5 pt-5">
  <h2 class="fw-bold mb-4">My Cart</h2>

  <?php if (!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0): ?>

      <div class="alert alert-info">Your cart is empty.</div>
      <a href="menu.php" class="btn btn-warning">Go to Menu</a>

  <?php else: ?>

      <table class="table table-bordered align-middle">
        <thead class="table-dark">
          <tr>
            <th>Item</th>
            <th>Price (AED)</th>
            <th>Quantity</th>
            <th>Subtotal (AED)</th>
            <th>Actions</th>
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
            <td><?= number_format($item['price'], 2) ?></td>

            <td>
              <a href="cart.php?change_qty=<?= $item['item_id'] ?>&action=minus" class="btn btn-sm btn-secondary">−</a>
              <span class="px-2"><?= $item['quantity'] ?></span>
              <a href="cart.php?change_qty=<?= $item['item_id'] ?>&action=plus" class="btn btn-sm btn-secondary">+</a>
            </td>

            <td><?= number_format($subtotal, 2) ?></td>

            <td>
              <a href="cart.php?remove=<?= $item['item_id'] ?>" class="btn btn-danger btn-sm">
                Remove
              </a>
            </td>
          </tr>
        <?php endforeach; ?>

        </tbody>
      </table>

      <div class="text-end">
        <h4>Total: <span class="text-success">AED <?= number_format($total, 2) ?></span></h4>

        <a href="menu.php" class="btn btn-secondary mt-2">Continue Shopping</a>
        <a href="checkout.php" class="btn btn-warning mt-2">Proceed to Checkout</a>
      </div>

  <?php endif; ?>

</div>

<?php include_once('include/footer.php'); ?>

</body>
</html>
