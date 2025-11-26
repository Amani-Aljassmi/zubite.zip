<?php
include_once('include/db_connect.php'); 

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $phone = trim($_POST['phone']);
    $campus_location = trim($_POST['campus_location']);
    $role = "student"; // default role

    // Basic validation
    if ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {

        // Check if email exists
        $check = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            $error = "Email is already registered.";
        } else {
            
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert user
            $query = $conn->prepare("INSERT INTO users (name, email, password, role, phone, campus_location) VALUES (?, ?, ?, ?, ?, ?)");
            $query->bind_param("ssssss", $name, $email, $hashed_password, $role, $phone, $campus_location);

            if ($query->execute()) {
                header('location:login.php');
            } else {
                $error = "Something went wrong. Please try again.";
            }
        }
    }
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
<br><br><br>
<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-5">

      <div class="card shadow-sm">
        <div class="card-body">
          <h3 class="text-center mb-4">Create Account</h3>

          <?php if ($success): ?>
              <div class="alert alert-success"><?= $success ?></div>
          <?php endif; ?>

          <?php if ($error): ?>
              <div class="alert alert-danger"><?= $error ?></div>
          <?php endif; ?>

          <form method="POST">

            <div class="mb-3">
              <label class="form-label">Full Name</label>
              <input type="text" class="form-control" name="name" required>
            </div>

            <div class="mb-3">
              <label class="form-label">ZU Email</label>
              <input type="email" class="form-control" name="email" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Phone Number</label>
              <input type="text" class="form-control" name="phone">
            </div>

            <div class="mb-3">
              <label class="form-label">Campus Location</label>
              <input type="text" class="form-control" name="campus_location">
            </div>

            <div class="mb-3">
              <label class="form-label">Password</label>
              <input type="password" class="form-control" name="password" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Confirm Password</label>
              <input type="password" class="form-control" name="confirm_password" required>
            </div>

            <button type="submit" class="btn btn-warning w-100">Sign Up</button>

            <p class="mt-3 text-center">
              Already have an account? <a href="login.php">Login</a>
            </p>

          </form>

        </div>
      </div>

    </div>
  </div>
</div>
<br><br>
  <?php
    $conn->close();
    require_once('include/footer.php');
  ?>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
