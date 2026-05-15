<?php
include 'classes.php';
$userObj = new User();

if (isset($_POST['register'])) {
    // السطر اللي كان فيه المشكلة في الصورة image_cdb497.png
    $res = $userObj->register($_POST['user'], $_POST['pass'], $_FILES['img']);
    if ($res == "Success") {
        header("Location: login.php");
    } else {
        echo "<p style='color:red'>$res</p>";
    }
}
?>
<form method="POST" enctype="multipart/form-data">
    <input type="text" name="user" placeholder="Username" required><br><br>
    <input type="password" name="pass" placeholder="Password" required><br><br>
    <input type="file" name="img" required><br><br>
    <button name="register">Register</button>
</form>