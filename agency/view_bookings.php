<?php include '../config/db.php'; ?>
<?php include '../includes/header.php'; ?>

<?php
// Protect page
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'agency'){
    die("Access denied");
}

$aid = $_SESSION['user']['id'];

$sql = "SELECT b.*, u.name, c.vehicle_model
        FROM bookings b
        JOIN users u ON b.customer_id = u.id
        JOIN cars c ON b.car_id = c.id
        WHERE c.agency_id = $aid";

$res = $conn->query($sql);
?>

<h2 class="page-title">📊 Booked Cars</h2>

<?php if($res->num_rows > 0){ ?>

    <?php while($row = $res->fetch_assoc()){ ?>

        <div class="booking-card">
            <p>
                <span class="label">👤 Customer:</span> 
                <span class="value"><?php echo $row['name']; ?></span>
            </p>

            <p>
                <span class="label">🚗 Car:</span> 
                <span class="value"><?php echo $row['vehicle_model']; ?></span>
            </p>

            <p>
                <span class="label">📅 Days:</span> 
                <span class="value"><?php echo $row['days']; ?></span>
            </p>
        </div>

    <?php } ?>

<?php } else { ?>

    <div class="card">
        <p>No bookings yet 🚫</p>
    </div>

<?php } ?>

<?php include '../includes/footer.php'; ?>