<?php include '../config/db.php'; ?>
<?php include '../includes/header.php'; ?>

<div class="card">
    <form method="POST">
        <input name="name" placeholder="Name" required>
        <input name="email" type="email" placeholder="Enter your email" required>
        <input name="password" type="password" placeholder="Enter your password" required>
        <button name="register">Register</button>
    </form>
</div>


<?php
if(isset($_POST['register'])){
    $name=$_POST['name'];
    $email=$_POST['email'];
    $pass=password_hash($_POST['password'],PASSWORD_DEFAULT);

    $conn->query("INSERT INTO users (name,email,password,role)
                  VALUES ('$name','$email','$pass','customer')");
    echo "Registered!";
}
?>