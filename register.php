<?php include "db.php"; ?>

<form method="post">
    Name: <input type="text" name="name" required><br><br>
    Email: <input type="email" name="email" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    <input type="submit" name="register" value="Register">
</form>

<?php
if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = md5($_POST['password']); // simple encryption

    $sql = "INSERT INTO users (name, email, password)
            VALUES ('$name', '$email', '$password')";

    mysqli_query($conn, $sql);
    echo "Registration successful";
}
?>
