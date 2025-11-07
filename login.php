<?php

include 'db.php';
session_start();

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);

    if($row && password_verify($password, $row['password'])){
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['role'] = $row['role'];
        header("Location: dashboard.php");
    } else {
        echo "อีเมลหรือรหัสผ่านไม่ถูกต้อง!!";
    }
}
?>

<a href="login.php">เข้าสู่ระบบ</a> | <a href="register.php">ลงทะเบียน</a>
<hr>

<form method="post">
Email: <input type="email" name="email"><br>
Password: <input type="password" name="password"><br>
<button name="login">เข้าสู่ระบบ</button>
</form>

