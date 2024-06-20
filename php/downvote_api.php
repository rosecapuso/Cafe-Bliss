<?php
include("Conn.php");
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $post_id = $_GET['post_id'];
  $user_id = $_SESSION['user_id'];

  $sql = "UPDATE post SET post_down_votes = post_down_votes - 1 WHERE post_id='$post_id'";
  $result = $conn->query($sql);
  echo 'OK';
}
