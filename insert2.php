<?php include "db.php"; ?>

<form method="post">
    Name: <input type="text" name="name" required><br><br>
    Email: <input type="email" name="email" required><br><br>
    Salary: <input type="number" name="salary" required><br><br>
    <input type="submit" name="submit" value="Insert">
</form>

<?php
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $salary = $_POST['salary'];

    $sql = "INSERT INTO employees (name, email, salary)
            VALUES ('$name', '$email', '$salary')";

    mysqli_query($conn, $sql);
    echo "Employee inserted successfully";
}
?>
