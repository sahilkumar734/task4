<?php

include 'config.php';
include 'includes/auth.php';

?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
</head>

<body>

<h2>Welcome</h2>

<p>
Logged in as:
<?php echo $_SESSION['username']; ?>
</p>

<p>
Role:
<?php echo $_SESSION['role']; ?>
</p>

<a href="add_post.php">
Add Post
</a>

<br><br>

<?php
if($_SESSION['role']=="admin")
{
?>
<a href="admin.php">
Admin Panel
</a>
<?php
}
?>

<br><br>

<a href="logout.php">
Logout
</a>

</body>
</html>