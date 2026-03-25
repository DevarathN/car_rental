<?php include '../config/db.php'; ?>
<?php include '../includes/header.php'; ?>
<div class="card">
    <form method="POST" class="">
        <input name="email" type="email" placeholder="Enter your email" required>
        <input name="password" type="password" placeholder="Enter your password" required>
        <button name="login">Login</button>
    </form>
</div>


<?php
if(isset($_POST['login'])){
    $email=$_POST['email'];
    $pass=$_POST['password'];

    $res=$conn->query("SELECT * FROM users WHERE email='$email'");
    $user=$res->fetch_assoc();

    if($user && password_verify($pass,$user['password'])){
        $_SESSION['user']=$user;

        if($user['role']=="agency"){
            header("Location: ../agency/dashboard.php");
        } else {
            header("Location: ../customer/dashboard.php");
        }
    } else {
        echo "Invalid login";
    }
}
?>