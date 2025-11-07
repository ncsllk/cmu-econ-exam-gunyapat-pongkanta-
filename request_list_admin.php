<?php

include 'db.php';
session_start();
if($_SESSION['role'] != "admin"){ exit("ไม่มีสิทธิ์"); }

$result = mysqli_query($conn, "SELECT requests.*, users.name FROM requests
JOIN users ON requests.user_id = users.id");

while($row = mysqli_fetch_assoc($result)){
    echo $row['name']." - ".$row['title']." - ".$row['status'];
    echo " <a href='approve.php?id={$row['id']}'>อนุมัติ</a> ";
    echo " <a href='reject.php?id={$row['id']}'>ปฏิเสธ</a><br>";
}
?>
