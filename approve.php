<?php 

include 'db.php';
$id = $_GET['id'];
mysqli_query($conn,"UPDATE requests SET status='Approved' WHERE id='$id'");
header("Location: requests_list_admin.php")

?>