<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register</title>
</head>
<body class="bg-light">
<?php include 'navbar.php'; ?>
<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name             = $_POST['name'];
    $email            = $_POST['email'];
    $password         = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password != $confirm_password) {
        echo '<div class="container mt-3">
                <div class="alert alert-danger"> Passwords do not match!</div>
              </div>';

    } elseif (strlen($password) < 4) {
        echo '<div class="container mt-3">
                <div class="alert alert-warning"> Password must be at least 4 characters!</div>
              </div>';

    } else {
        echo '<div class="container mt-3">
                <div class="alert alert-success">
                   Registration Successful!<br>
                  Welcome <strong>' . $name . '</strong>!
                </div>
              </div>';
    }
}
?>

<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card shadow">

        <div class="card-header bg-success text-white text-center">
          <h4> Register</h4>
        </div>

        <div class="card-body p-4">
          <form action="" method="POST">

            <div class="mb-3">
              <label class="form-label fw-bold"> Full Name</label>
              <input type="text" name="name" class="form-control"
                     placeholder="Enter your name" required>
            </div>

            <div class="mb-3">
              <label class="form-label fw-bold"> Email</label>
              <input type="email" name="email" class="form-control"
                     placeholder="example@email.com" required>
            </div>

            <div class="mb-3">
              <label class="form-label fw-bold"> Password</label>
              <input type="password" name="password" class="form-control"
                     placeholder="Enter password" required>
            </div>

            <div class="mb-3">
              <label class="form-label fw-bold"> Confirm Password</label>
              <input type="password" name="confirm_password" class="form-control"
                     placeholder="Repeat password" required>
            </div>
            <div class="d-grid">
              <button type="submit" class="btn btn-success btn-lg">Register</button>
            </div>

          </form>

          <div class="text-center mt-3">
            <p>Already have account? <a href="login.php">Login here</a></p>
          </div>

        </div>
      </div>
    </div>
  </div>
</div>

</body>
</html>