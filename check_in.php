<?php include("includes/header.php"); ?>

<div class="container mt-5">
    <h3 class="text-center mb-4">Employee Check In / Check Out</h3>

<?php
include("db.php");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT * FROM employees");

if($result->num_rows > 0) {
?>

    <table class="table table-bordered text-center">
        <tr class="bg-dark text-white">
            <th>ID</th>
            <th>Name</th>
            <th>Action</th>
        </tr>

        <?php while($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td>
                <a href="mark_checkin.php?id=<?php echo $row['id']; ?>" class="btn btn-success btn-sm">Check In</a>
                <a href="mark_checkout.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm">Check Out</a>
                <a href="delete_employee.php?id=<?php echo $row['id']; ?>" 
                class="btn btn-dark btn-sm"
                onclick="return confirm('Are you sure you want to delete this employee?');">
                Delete
                </a>
            </td>
        </tr>
        <?php } ?>

    </table>

<?php
} else {
    echo "<div class='alert alert-warning text-center'>No employees found!</div>";
}
?>

</div>

<?php include("includes/footer.php"); ?>