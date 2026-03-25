<?php include '../config/db.php'; ?>
<?php include '../includes/header.php'; ?>

<?php
if($_SESSION['user']['role']!='agency'){
    die("Access denied");
}

$id = $_GET['id'];

// Fetch car data
$res = $conn->query("SELECT * FROM cars WHERE id=$id");
$car = $res->fetch_assoc();
?>

<h2>Edit Car</h2>
<div class="card">
    <form method="POST">
        <input name="model" value="<?php echo $car['vehicle_model']; ?>" required>
        <input name="number" value="<?php echo $car['vehicle_number']; ?>" required>
        <input name="capacity" type="number" value="<?php echo $car['seating_capacity']; ?>" required>
        <input name="rent" type="number" value="<?php echo $car['rent_per_day']; ?>" required>
        <button name="update">Update</button>
    </form>

</div>

<?php
if(isset($_POST['update'])){
    $conn->query("UPDATE cars SET 
        vehicle_model='{$_POST['model']}',
        vehicle_number='{$_POST['number']}',
        seating_capacity='{$_POST['capacity']}',
        rent_per_day='{$_POST['rent']}'
        WHERE id=$id");

    echo "Updated successfully!";
}
?>