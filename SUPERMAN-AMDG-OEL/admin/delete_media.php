<?php
session_start();
$id = $_GET['id'];
include "../connection/db.php";
mysqli_query($conn, "DELETE FROM appearances WHERE media_id='$id'");
mysqli_query($conn, "DELETE FROM user_favorites WHERE media_id='$id'");
mysqli_query($conn, "DELETE FROM media WHERE media_id='$id'");
$_SESSION['status'] = "Successfully Deleted!";
header('Location: media.php');
?>