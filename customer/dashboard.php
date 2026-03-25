<?php include '../config/db.php'; ?>
<?php include '../includes/header.php'; ?>

<?php
if(!isset($_SESSION['user']) || $_SESSION['user']['role']!='customer'){
    die("Access denied");
}
?>

<h2>Customer Dashboard</h2>

<p>Welcome, <?php echo $_SESSION['user']['name']; ?></p>
<div class="customer-dashboard-btns">
<a href="../public/available_cars.php">🚗 View Available Cars</a><br><br>
<a href="../auth/logout.php">🚪 Logout</a>
</div>
