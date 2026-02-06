<?php
include "db.php";

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM employees WHERE emp_id=$id");
$row = mysqli_fetch_assoc($result);
?>

<form method="post">
    Name: <input type="text" name="name" value="<?php echo $row['name']; ?>"><br><br>
    Email: <input type="email" name="email" value="<?php echo $row['email']; ?>"><br><br>
    Salary: <input type="number" name="salary" value="<?php echo $row['salary']; ?>"><br><br>
    <input type="submit" name="update" value="Update">
</form>

<?php
if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $salary = $_POST['salary'];

    mysqli_query($conn, "UPDATE employees 
        SET name='$name', email='$email', salary='$salary'
        WHERE emp_id=$id");

    header("Location: display.php");
}
?>
