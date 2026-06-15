<?php

include 'config.php';
include 'includes/auth.php';

$message="";

if($_SERVER["REQUEST_METHOD"]=="POST")
{
$title=trim($_POST['title']);
$content=trim($_POST['content']);

if(empty($title))
{
$message="Title Required";
}
elseif(strlen($title)<3)
{
$message="Title too short";
}
else
{
$stmt=
mysqli_prepare(
$conn,
"INSERT INTO posts(title,content)
VALUES(?,?)"
);

mysqli_stmt_bind_param(
$stmt,
"ss",
$title,
$content
);

mysqli_stmt_execute($stmt);

$message="Post Added";
}
}
?>

<!DOCTYPE html>
<html>
<head>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Add Post</h2>

<div class="alert alert-info">
<?php echo $message; ?>
</div>

<form method="POST">

<input
name="title"
class="form-control mb-3"
placeholder="Title"
required
minlength="3">

<textarea
name="content"
class="form-control mb-3"
required></textarea>

<button class="btn btn-primary">
Save
</button>

</form>

</div>

</body>
</html>