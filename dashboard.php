<?php 
include 'db.php';
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$uid = $_SESSION['user_id'];

// ดึงคำขอของ user จากฐานข้อมูล
$sql = "SELECT * 
        FROM requests 
        WHERE user_id = $uid 
        ORDER BY id DESC LIMIT 5";
$result = mysqli_query($conn, $sql);
?>



<h3>โพสล่าสุด</h3>
<table border="1" cellpadding="6">
    <tr>
        <th>โพส</th>
        <th>รายละเอียด</th>    
    </tr>

    <?php while($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?php echo $row['title']; ?></td>
        <td><?php echo $row['detail']; ?></td>
        
       
    </tr>
    <?php } ?>
</table>

<br>
<a href="request_list_user.php">ดูทั้งหมด</a>


