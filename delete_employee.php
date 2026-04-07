<?php
include("db.php");

if(isset($_GET['id'])) {
    $id = intval($_GET['id']); // सुरक्षा (convert to integer)

    // Start transaction (important for consistency)
    $conn->begin_transaction();

    try {
        // 1. Delete attendance records first
        $stmt1 = $conn->prepare("DELETE FROM attendance WHERE employee_id = ?");
        $stmt1->bind_param("i", $id);
        $stmt1->execute();

        // 2. Delete employee
        $stmt2 = $conn->prepare("DELETE FROM employees WHERE id = ?");
        $stmt2->bind_param("i", $id);
        $stmt2->execute();

        // Commit changes
        $conn->commit();

        header("Location: check_in.php");
        exit();

    } catch (Exception $e) {
        // Rollback if error
        $conn->rollback();
        echo "Error deleting record: " . $e->getMessage();
    }

} else {
    echo "Invalid request!";
}
?>