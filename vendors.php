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



  <!-- Vendors Section (Dynamic) -->
  <section id="vendors" class="py-5">
    <div class="container text-center">
      <br><br><br>
      <h2 class="fw-bold mb-4">Popular ZU Vendors</h2>
      <div class="row g-4">
        <?php
          $vendorQuery = "SELECT * FROM vendors WHERE status = 'OPEN'";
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
  <?php
    $conn->close();
    require_once('include/footer.php');
  ?>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
