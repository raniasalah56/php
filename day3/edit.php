<?php
include 'classes.php';
$userObj = new User();
$nameToEdit = $_GET['name'];

if (isset($_POST['update'])) {
    $userObj->update($nameToEdit, $_POST['new_name'], $_POST['new_pass']);
    header("Location: home.php");
}
?>
<form method="POST">
    <h3>Edit User: <?php echo $nameToEdit; ?></h3>
    <input type="text" name="new_name" placeholder="New Username" required><br><br>
    <input type="password" name="new_pass" placeholder="New Password" required><br><br>
    <button name="update">Update Data</button>
</form>