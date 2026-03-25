<!DOCTYPE html>
<html>
<head>
    <title>Car Rental</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>
<body>

<nav>
    <a href="../public/index.php">Home</a>
    <a href="../public/available_cars.php">Cars</a>

    <?php if(isset($_SESSION['user'])): ?>
        <a href="../auth/logout.php">Logout</a>
    <?php else: ?>
        <a href="../auth/login.php">Login</a>
    <?php endif; ?>
</nav>

<div class="container">