<?php

session_start();

$conn = mysqli_connect(
"localhost",
"root",
"",
"blog_db"
);

if(!$conn){
die("Connection Failed");
}

?>