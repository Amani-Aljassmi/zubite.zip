<?php
session_start();
include_once('include/db_connect.php');

if (isset($_GET['add_to_cart'])) {

    // User must be logged in
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }

    $item_id = intval($_GET['add_to_cart']);

    // Fetch item from DB
    $query = $conn->prepare("SELECT * FROM menu_items WHERE item_id = ?");
    $query->bind_param("i", $item_id);
    $query->execute();
    $result = $query->get_result();

    if ($result->num_rows > 0) {

        $item = $result->fetch_assoc();

        // Initialize the cart
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        // Check if item already exists
        if (isset($_SESSION['cart'][$item_id])) {
            $_SESSION['cart'][$item_id]['quantity'] += 1;
        } else {
            $_SESSION['cart'][$item_id] = [
                "item_id" => $item['item_id'],
                "name" => $item['item_name'],
                "price" => $item['price'],
                "quantity" => 1
            ];
        }
    }

    header("Location: menu.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ZU Eats | Zayed University Food Ordering System</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php
include_once('include/header.php');
?>

<!-- Menu Section -->
<section id="menu" class="py-5 bg-light">
  <div class="container text-center">
    <br><br><br>
    <h2 class="fw-bold mb-4">Top Picks on Campus</h2>
    <div class="row g-4">

      <?php
      $menuQuery = "
        SELECT mi.*, v.vendor_name 
        FROM menu_items mi 
        JOIN vendors v ON mi.vendor_id = v.vendor_id 
        WHERE mi.availability = 1 
        ORDER BY mi.item_id DESC";

      $menuResult = $conn->query($menuQuery);

      if ($menuResult && $menuResult->num_rows > 0) {
        while ($item = $menuResult->fetch_assoc()) {

          $image = !empty($item['image_url']) ? $item['image_url'] : 'img/default_food.jpg';

          echo '
            <div class="col-md-3">
              <div class="card border-0 shadow-sm h-100">
                <img src="img/' . htmlspecialchars($image) . '" class="card-img-top" alt="' . htmlspecialchars($item['item_name']) . '">

                <div class="card-body">
                  <h6 class="card-title">' . htmlspecialchars($item['item_name']) . '</h6>
                  <p class="text-muted mb-1">AED ' . htmlspecialchars($item['price']) . '</p>
                  <small class="text-secondary d-block mb-3">' . htmlspecialchars($item['vendor_name']) . '</small>';
                  
          // Show different buttons depending on login status
          if (isset($_SESSION['user_id'])) {
            echo '
                  <a href="menu.php?add_to_cart=' . $item['item_id'] . '" 
                     class="btn btn-warning btn-sm w-100">
                     Add to Cart
                  </a>';
          } else {
            echo '
                  <a href="login.php" 
                     class="btn btn-secondary btn-sm w-100">
                     Login to Order
                  </a>';
          }

          echo '
                </div>
              </div>
            </div>
          ';
        }
      } else {
        echo "<p>No menu items available.</p>";
      }
      ?>

    </div>
  </div>
</section>

<?php
$conn->close();
require_once('include/footer.php');
?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
