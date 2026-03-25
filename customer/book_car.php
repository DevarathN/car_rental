<?php include '../config/db.php'; ?>
<?php include '../includes/header.php'; ?>

<?php
if($_SESSION['user']['role']!='customer') die("Only customers allowed");

$car_id=$_POST['car_id'];
$days=$_POST['days'];
$date=$_POST['date'];

$car=$conn->query("SELECT rent_per_day FROM cars WHERE id=$car_id")->fetch_assoc();
$total=$car['rent_per_day']*$days;

$conn->query("INSERT INTO bookings (car_id,customer_id,start_date,days,total_amount)
VALUES ($car_id,{$_SESSION['user']['id']},'$date',$days,$total)");

echo "Booked!";
?>