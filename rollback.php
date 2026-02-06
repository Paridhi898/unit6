<?php
$conn = mysqli_connect("localhost", "root", "", "Company");

if (!$conn) {
    die("Connection failed");
}

// Disable auto-commit
mysqli_autocommit($conn, false);

try {
    // Step 1: Deduct salary from employee 1
    $sql1 = "UPDATE employees SET salary = salary - 5000 WHERE emp_id = 1";
    if (!mysqli_query($conn, $sql1)) {
        throw new Exception("Error in first query");
    }

    // Step 2: Add salary to employee 2
    $sql2 = "UPDATE employees SET salary = salary + 5000 WHERE emp_id = 2";
    if (!mysqli_query($conn, $sql2)) {
        throw new Exception("Error in second query");
    }

    // If both succeed
    mysqli_commit($conn);
    echo "Transaction successful. Changes committed.";

} catch (Exception $e) {
    // If any error occurs
    mysqli_rollback($conn);
    echo "Transaction failed. Rollback executed.";
}

// Enable auto-commit again
mysqli_autocommit($conn, true);
?>
