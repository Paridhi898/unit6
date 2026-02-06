<?php
include "db.php";

$id    = $_POST['id'];
$name  = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];

$query = "UPDATE record SET name='$name', email='$email', phone='$phone' WHERE id=$id";
mysqli_query($conn, $query);

header("Location: index.php");
?>
