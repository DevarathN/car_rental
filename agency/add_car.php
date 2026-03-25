<?php include '../config/db.php'; ?>
<?php include '../includes/header.php'; ?>

<?php if($_SESSION['user']['role']!='agency') die("Access denied"); ?>
<div class="card">
    <form method="POST" enctype="multipart/form-data">
        <input name="model" placeholder="Model" required>
        <input name="number" placeholder="Vehicle Number" required>
        <input name="capacity" type="number" placeholder="Seating Capacity" required>
        <input name="rent" type="number" placeholder="Rent per day" required>

        <input type="file" name="image" required>

        <button name="add">Add Car</button>
    </form>
</div>


<?php
if(isset($_POST['add'])){
    $uid = $_SESSION['user']['id'];

    $imageName = $_FILES['image']['name'];
    $tmpName = $_FILES['image']['tmp_name'];

    move_uploaded_file($tmpName, "../assets/images/".$imageName);

    $conn->query("INSERT INTO cars 
    (agency_id, vehicle_model, vehicle_number, seating_capacity, rent_per_day, image)
    VALUES 
    ($uid,'{$_POST['model']}','{$_POST['number']}','{$_POST['capacity']}','{$_POST['rent']}','$imageName')");
}
?>