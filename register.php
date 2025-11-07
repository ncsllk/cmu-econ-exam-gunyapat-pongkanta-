<?php
include 'db.php';

if(isset($_POST['register'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users(name,email,password) VALUES('$name','$email','$password')";
    mysqli_query($conn, $sql);
    header("Location: login.php");
}
?>


<form method="post">
    Username:<input type= "text" name="name"> <br>
    Email:<input type= "email" name="email"> <br>
    Password: <input type= "password" name="password"> <br>
    <button name = "register">ลงทะเบียน</button>
</form>

<a href="login.php">เข้าสู่ระบบ</a>
<hr>
