<?php
include 'db.php';
session_start();

if(isset($_POST['save'])){
    $title = $_POST['title'];
    $detail = $_POST['detail'];
    $uid = $_SESSION['user_id'];
    $sql = "INSERT INTO requests(user_id,title,detail,req_date) 
            VALUES('$uid','$title','$detail',CURDATE())";
    mysqli_query($conn,$sql);
    header("Location: request_list_user.php");
}
?>

<form method="post">
หัวข้อ: <input type="text" name="title"><br>
รายละเอียด: <textarea name="detail"></textarea><br>
<button name="save">บันทึกบทความ</button>
</form>
