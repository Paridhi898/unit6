<?php include "db.php"; ?>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Salary</th>
    <th>Action</th>
</tr>

<?php
$result = mysqli_query($conn, "SELECT * FROM employees");

while ($row = mysqli_fetch_assoc($result)) {
?>
<tr>
    <td><?php echo $row['emp_id']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td><?php echo $row['salary']; ?></td>
    <td>
        <a href="delete.php?id=<?php echo $row['emp_id']; ?>">Delete</a> |
        <a href="edit.php?id=<?php echo $row['emp_id']; ?>">Edit</a>
    </td>
</tr>
<?php } ?>
</table>
