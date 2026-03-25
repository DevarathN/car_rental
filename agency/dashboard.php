<?php include '../config/db.php'; ?>
<?php include '../includes/header.php'; ?>

<?php
if(!isset($_SESSION['user']) || $_SESSION['user']['role']!='agency'){
    die("Access denied");
}
?>

<h2>Agency Dashboard</h2>

<p>Welcome, <?php echo $_SESSION['user']['name']; ?></p>
<div class="agency-dashboard-btns">
<a href="add_car.php">➕ Add New Car</a><br><br>
<a href="view_bookings.php">📊 View Bookings</a><br><br>
<a href="../auth/logout.php">🚪 Logout</a>
</div>
