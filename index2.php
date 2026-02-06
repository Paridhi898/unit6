<?php include "db.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Employee Management</title>
</head>
<body>

<h2>Add Employee</h2>

<form method="POST" action="insert.php">
    Name: <input type="text" name="name" required><br><br>
    Email: <input type="email" name="email" required><br><br>
    Department: <input type="text" name="department" required><br><br>
    Salary: <input type="number" step="0.01" name="salary" required><br><br>
    <button type="submit">Insert</button>
</form>

<hr>

<h2>Employee List</h2>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Department</th>
    <th>Salary</th>
    <th>Actions</th>
</tr>

<?php
$result = mysqli_query($conn, "SELECT * FROM employees ORDER BY emp_id DESC");

while ($row = mysqli_fetch_assoc($result)) {
?>
<tr>
    <td><?php echo $row['emp_id']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td><?php echo $row['department']; ?></td>
    <td><?php echo $row['salary']; ?></td>
    <td>
        <a href="edit.php?id=<?php echo $row['emp_id']; ?>">Edit</a> |
        <a href="delete.php?id=<?php echo $row['emp_id']; ?>" onclick="return confirm('Delete this employee?')">Delete</a>
    </td>
</tr>
<?php } ?>

</table>

</body>
</html>
