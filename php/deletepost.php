<?php
include("Conn.php");
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $post_id = $_GET['post_id'];
  echo $post_id;

  $sql = "DELETE FROM post WHERE post_id='$post_id'";
  $result = $conn->query($sql);
  echo 'OK';
}