<?php
session_start();
require_once "../connection/db.php";

if(!isset($_SESSION['user_id'])) {
  echo json_encode(['status' => 'error', 'message' => 'Not logged in']);
  exit();
}

$user_id    = $_SESSION['user_id'];
$insight_id = $_POST['insight_id'];

$check = mysqli_query($conn, "SELECT * FROM user_favorites WHERE user_id='$user_id' AND media_id='$insight_id'");

if(mysqli_num_rows($check) > 0) {
  mysqli_query($conn, "DELETE FROM user_favorites WHERE user_id='$user_id' AND media_id='$insight_id'");
  echo json_encode(['status' => 'removed']);
} else {
  mysqli_query($conn, "INSERT INTO user_favorites (user_id, media_id) VALUES ('$user_id', '$insight_id')");
  echo json_encode(['status' => 'added']);
}
?>