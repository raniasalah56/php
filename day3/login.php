<?php
include 'classes.php';
$userObj = new User();

if (isset($_POST['login'])) {
    $users = $userObj->read(); // غيرنا getAllUsers لـ read
    $found = false;
    foreach ($users as $line) {
        $parts = explode("|", $line);
        if (count($parts) >= 2) {
            list($u, $p) = $parts;
            if ($_POST['user'] == $u && $_POST['pass'] == $p) {
                $found = true;
                break;
            }
        }
    }
    if ($found) { header("Location: home.php"); } 
    else { echo "<p style='color:red'>Invalid credentials!</p>"; }
}
?>
<form method="POST">
    <input type="text" name="user" placeholder="Username" required><br><br>
    <input type="password" name="pass" placeholder="Password" required><br><br>
    <button name="login">Login</button>
</form>