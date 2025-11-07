<?php

include 'db.php';
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$uid = $_SESSION['user_id'];

$sql = "SELECT * FROM requests WHERE user_id = $uid ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<h2>ประวัติคำขอของฉัน</h2>
<a href="dashboard.php">กลับเมนูหลัก</a>
<br><br>

<table border="1" cellpadding="8">
    <tr>
        <th>หัวข้อคำขอ</th>
        <th>รายละเอียด</th>
        <th>วันที่ขอ</th>
        <th>สถานะ</th>
        <th>แก้ไข</th>
        <th>ลบ</th>
    </tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?php echo $row['title']; ?></td>
        <td><?php echo $row['detail']; ?></td>
        <td><?php echo $row['req_date']; ?></td>
        <td><?php echo $row['status']; ?></td>
        <td><a href="request_edit.php?id=<?php echo $row['id']; ?>">แก้ไข</a></td>
        <td><a href="request_delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('ยืนยันการลบ?');">ลบ</a></td>
    </tr>
<?php } ?>
</table>
