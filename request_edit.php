<?php

include 'db.php';
session_start();
$id = $_GET['id'];

if(isset($_POST['update'])){
    $title = $_POST['title'];
    $detail = $_POST['detail'];
    mysqli_query($conn, "UPDATE requests SET title='$title', detail='$detail' WHERE id=$id");
    header("Location: request_list_user.php");
}

$result = mysqli_query($conn, "SELECT * FROM requests WHERE id=$id");
$row = mysqli_fetch_assoc($result);

?>

<h2>แก้ไขบทความ</h2>
<form method="post">
หัวข้อ: <input type="text" name="title" value="<?php echo $row['title']; ?>"><br>
รายละเอียด:<br>
<textarea name="detail"><?php echo $row['detail']; ?></textarea><br>
<button name="update">บันทึก</button>
</form>
