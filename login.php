<?php

include 'config.php';

$error="";

if($_SERVER["REQUEST_METHOD"]=="POST")
{
$username=trim($_POST['username']);
$password=trim($_POST['password']);

$stmt =
mysqli_prepare(
$conn,
"SELECT * FROM users WHERE username=?"
);

mysqli_stmt_bind_param(
$stmt,
"s",
$username
);

mysqli_stmt_execute($stmt);

$result=
mysqli_stmt_get_result($stmt);

$user=
mysqli_fetch_assoc($result);

if($user && password_verify($password,$user['password']))
{
$_SESSION['user_id']=$user['id'];
$_SESSION['username']=$user['username'];
$_SESSION['role']=$user['role'];

header("Location: dashboard.php");
exit();
}
else
{
$error="Invalid Login";
}
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Login</h2>

<?php if($error!=""){ ?>
<div class="alert alert-danger">
<?php echo $error; ?>
</div>
<?php } ?>

<form method="POST">

<input
class="form-control mb-3"
name="username"
placeholder="Username"
required>

<input
type="password"
class="form-control mb-3"
name="password"
placeholder="Password"
required>

<button class="btn btn-success">
Login
</button>

</form>

</div>

</body>
</html>