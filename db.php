<?php
$host = "localhost"; // sever ฐานข้อมูล
$user = "root"; // ชื่อผู้ใช้ MySQL(XAMPP ใช้ root)
$pass = ""; // รหัสผ่าน(ใน XAMPP มักเว้นว่างไว้)
$dbname = "blogs_db"; //ชื่อฐานข้อมูลที่ใช้

$conn = mysqli_connect($host,$user,$pass,$dbname);

if(!$conn){
    die("Connection failed: ".mysqli_connect_error());
}

?>