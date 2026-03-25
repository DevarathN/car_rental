<?php include '../includes/header.php'; ?>

<?php include '../config/db.php'; ?>

<h2>Available Cars</h2>

<div class="grid">

<?php
$res = $conn->query("SELECT * FROM cars");

while($row = $res->fetch_assoc()){
?>

    <div class="card">
        <img src="/car_rental/assets/images/<?php echo $row['image']; ?>" class="car-img">
        <h3><?php echo $row['vehicle_model']; ?></h3>
        
        <p><strong>🚘 Number:</strong> <?php echo $row['vehicle_number']; ?></p>
        <p><strong>👥 Seats:</strong> <?php echo $row['seating_capacity']; ?></p>
        <p><strong>💰 Price:</strong> ₹<?php echo $row['rent_per_day']; ?> / day</p>

        <?php if(isset($_SESSION['user']) && $_SESSION['user']['role']=="customer"){ ?>

            <form action="../customer/book_car.php" method="POST">

                <input type="hidden" name="car_id" value="<?php echo $row['id']; ?>">

                <input type="date" name="date" required>

                <select name="days">
                    <option value="1">1 Day</option>
                    <option value="2">2 Days</option>
                    <option value="3">3 Days</option>
                </select>

                <button type="submit" style=`display:inline-block`>Rent Car</button>
            </form>

        <?php } else { ?>

            <a class="button" href="../auth/login.php">Login to Rent</a>

        <?php } ?>

    </div>

<?php } ?>

</div>

<?php include '../includes/footer.php'; ?>