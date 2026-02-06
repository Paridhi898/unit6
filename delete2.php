<?php
include "db.php";

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM employees WHERE emp_id=$id");

header("Location: display.php");
?>
