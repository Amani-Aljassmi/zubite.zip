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
    include_once('include/db_connect.php'); // Your DB connection file
  ?>

  <!-- Hero Section -->
  <section id="home" class="hero d-flex align-items-center text-center text-white">
    <div class="container">
      <h1 class="display-4 fw-bold">Welcome to ZU Eats</h1>
      <p class="lead mt-3">Order delicious meals from your favorite campus cafés — quick, easy, and smart.</p>
      <a href="#menu" class="btn btn-warning btn-lg mt-4">Order Now</a>
    </div>
  </section>

  <!-- Features Section -->
  <section id="features" class="py-5 bg-light text-center">
    <div class="container">
      <h2 class="mb-4 fw-bold">Why ZU Eats?</h2>
      <div class="row g-4 mt-4">
        <div class="col-md-4">
          <i class="fa-solid fa-utensils fa-3x text-warning mb-3"></i>
          <h5 class="fw-bold">All Cafés in One App</h5>
          <p>Order from any Zayed University café or food outlet in a few taps.</p>
        </div>
        <div class="col-md-4">
          <i class="fa-solid fa-bolt fa-3x text-warning mb-3"></i>
          <h5 class="fw-bold">Fast & Contactless</h5>
          <p>Skip the lines and enjoy contactless pickup or delivery across campus.</p>
        </div>
        <div class="col-md-4">
          <i class="fa-solid fa-credit-card fa-3x text-warning mb-3"></i>
          <h5 class="fw-bold">Multiple Payment Options</h5>
          <p>Pay securely using cards, wallets, or cash — whatever suits you best.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Vendors Section (Dynamic) -->
  <section id="vendors" class="py-5">
    <div class="container text-center">
      <h2 class="fw-bold mb-4">Popular ZU Vendors</h2>
      <div class="row g-4">
        <?php
          $vendorQuery = "SELECT * FROM vendors WHERE status = 'OPEN' LIMIT 6";
          $vendorResult = $conn->query($vendorQuery);
          if ($vendorResult && $vendorResult->num_rows > 0) {
            while ($vendor = $vendorResult->fetch_assoc()) {
              echo '
                <div class="col-md-4">
                  <div class="card border-0 shadow h-100">
                    <img src="img/vendor_default.jpg" class="card-img-top" alt="' . htmlspecialchars($vendor['vendor_name']) . '">
                    <div class="card-body">
                      <h5 class="card-title">' . htmlspecialchars($vendor['vendor_name']) . '</h5>
                      <p class="card-text">
                        Location: ' . htmlspecialchars($vendor['location']) . '<br>
                        Open: ' . htmlspecialchars($vendor['open_time']) . ' - ' . htmlspecialchars($vendor['close_time']) . '
                      </p>
                    </div>
                  </div>
                </div>
              ';
            }
          } else {
            echo "<p>No vendors are currently open.</p>";
          }
        ?>
      </div>
    </div>
  </section>

  <!-- Menu Section (Dynamic) -->
  <section id="menu" class="py-5 bg-light">
    <div class="container text-center">
      <h2 class="fw-bold mb-4">Top Picks on Campus</h2>
      <div class="row g-4">
        <?php
          $menuQuery = "
            SELECT mi.*, v.vendor_name 
            FROM menu_items mi 
            JOIN vendors v ON mi.vendor_id = v.vendor_id 
            WHERE mi.availability = 1 
            ORDER BY mi.item_id DESC 
            LIMIT 8";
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
                      <small class="text-secondary">' . htmlspecialchars($item['vendor_name']) . '</small>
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

  <!-- How It Works -->
  <section id="how-it-works" class="py-5">
    <div class="container text-center">
      <h2 class="fw-bold mb-4">How ZU Eats Works</h2>
      <div class="row g-4">
        <div class="col-md-3">
          <i class="fa-solid fa-user-plus fa-3x text-warning mb-3"></i>
          <h6>1. Sign Up / Login</h6>
          <p>Use your ZU email to create an account and get started instantly.</p>
        </div>
        <div class="col-md-3">
          <i class="fa-solid fa-utensils fa-3x text-warning mb-3"></i>
          <h6>2. Browse Menu</h6>
          <p>Explore all cafés and dishes available on campus from your device.</p>
        </div>
        <div class="col-md-3">
          <i class="fa-solid fa-cart-shopping fa-3x text-warning mb-3"></i>
          <h6>3. Place Your Order</h6>
          <p>Select pickup or delivery, customize your meal, and confirm.</p>
        </div>
        <div class="col-md-3">
          <i class="fa-solid fa-motorcycle fa-3x text-warning mb-3"></i>
          <h6>4. Enjoy Your Meal</h6>
          <p>Pick it up or have it delivered to your campus location — easy!</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Testimonials -->
  <section class="py-5 bg-light text-center">
    <div class="container">
      <h2 class="fw-bold mb-4">What ZU Students Say</h2>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="card border-0 shadow-sm p-4">
            <i class="fa-solid fa-quote-left text-warning mb-3"></i>
            <p>“ZU Eats saves me so much time between classes. I can order and pick up in minutes!”</p>
            <h6 class="fw-bold mt-3">— Aisha Al Mansoori</h6>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card border-0 shadow-sm p-4">
            <i class="fa-solid fa-quote-left text-warning mb-3"></i>
            <p>“Love the delivery service! Perfect for when I’m studying late at the library.”</p>
            <h6 class="fw-bold mt-3">— Sara Al Zaabi</h6>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card border-0 shadow-sm p-4">
            <i class="fa-solid fa-quote-left text-warning mb-3"></i>
            <p>“All my favorite cafés in one place — super convenient and fast!”</p>
            <h6 class="fw-bold mt-3">— Mohammed Al Nahyan</h6>
          </div>
        </div>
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
