<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
</head>
<body class="bg-light">

<?php include 'navbar.php'; ?>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $email    = $_POST['email'];
    $password = $_POST['password'];
    $correct_email    = "rania@gmail.com";
    $correct_password = "1234";

    if ($email == $correct_email && $password == $correct_password) {
        echo '<div class="container mt-3">
                <div class="alert alert-success"> Login Successful! Welcome back!</div>
              </div>';
    } else {
        echo '<div class="container mt-3">
                <div class="alert alert-danger"> Wrong email or password!</div>
              </div>';
    }
}
?>

<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-5">
      <div class="card shadow">

        <div class="card-header bg-primary text-white text-center">
          <h4>Login</h4>
        </div>

        <div class="card-body p-4">
          <form action="" method="POST">

            <div class="mb-3">
              <label class="form-label fw-bold"> Email</label>
              <input type="email" name="email" class="form-control"
                      required>
            </div>

            <div class="mb-3">
              <label class="form-label fw-bold"> Password</label>
              <input type="password" name="password" class="form-control"
                     placeholder="Enter password" required>
            </div>

            <div class="d-grid">
              <button type="submit" class="btn btn-primary btn-lg">Login</button>
            </div>

          </form>

          <div class="text-center mt-3">
            <p> <a href="register.php">Register here</a></p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

</body>
</html>