<?php

include 'config.php';

include 'includes/auth.php';

include 'includes/admin_only.php';

?>

<!DOCTYPE html>
<html>
<head>
<title>Admin</title>
</head>

<body>

<h1>Admin Panel</h1>

<p>
Only admins can access this page.
</p>

<a href="dashboard.php">
Dashboard
</a>

</body>
</html>