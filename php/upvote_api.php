<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
  $post_id = $_GET['post_id'];
  $user_id = $_SESSION['user_id'];

  echo $post_id . ' ' . $user_id;
}
