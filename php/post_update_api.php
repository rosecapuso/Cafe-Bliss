<?php
include("Conn.php");
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $post_id = $_GET['post_id'];
  $user_id = $_SESSION['user_id'];
  $new_content = $_POST['new_content'];

  $sql = "UPDATE post SET post_content='$new_content' WHERE post_id='$post_id' AND user_id='$user_id'";
  $result = $conn->query($sql);
  echo 'OK';
}
