<?php
include "db.php";

$id = $_POST['emp_id'];
$name = $_POST['name'];
$email = $_POST['email'];
$department = $_POST['department'];
$salary = $_POST['salary'];

$query = "UPDATE employees 
          SET name='$name', email='$email', department='$department', salary='$salary'
          WHERE emp_id=$id";

mysqli_query($conn, $query);

header("Location: index.php");
?>
