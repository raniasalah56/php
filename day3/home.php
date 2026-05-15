<?php
include 'classes.php';
$userObj = new User();

if (isset($_GET['del'])) {
    $userObj->delete($_GET['del']);
    header("Location: home.php");
}

$allUsers = $userObj->read();
?>
<table border="1" cellpadding="10" style="border-collapse: collapse;">
    <tr style="background:#eee"><th>Username</th><th>Image</th><th>Actions</th></tr>
    <?php foreach ($allUsers as $line): 
        $parts = explode("|", $line);
        if (count($parts) >= 3): list($u, $p, $img) = $parts; ?>
        <tr>
            <td><?= $u ?></td>
            <td><img src="<?= $img ?>" width="50"></td>
            <td>
                <a href="edit.php?name=<?= $u ?>">Edit</a> | 
                <a href="?del=<?= $u ?>" onclick="return confirm('Delete?')">Delete</a>
            </td>
        </tr>
    <?php endif; endforeach; ?>
</table>
<br><a href="register.php">Add New User</a>