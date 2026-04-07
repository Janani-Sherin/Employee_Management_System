<?php
session_start();

// Check login
if(!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
?>

<?php include("includes/header.php"); ?>

<div class="container mt-5">
    <h2>Welcome, <?php echo $_SESSION['admin']; ?> 👋</h2>
    <p>This is your admin dashboard.</p>

    <a href="logout.php" class="btn btn-danger">Logout</a>
</div>

<?php include("includes/footer.php"); ?>