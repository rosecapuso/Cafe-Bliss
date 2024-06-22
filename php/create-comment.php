<?php
include 'Conn.php';
session_start();

$conn = new mysqli("localhost", "root", "", "mechiconnect");
if ($conn->connect_error) {
   die("Could not connnect database" . $conn->connect_error);
}


$redirect_url = 'index.php';
if (isset($_GET['redirect_url'])) {
  $redirect_url = $_GET['redirect_url'];
}

$redirect_url = 'userprofile.php';
if (isset($_GET['redirect_url'])) {
  $redirect_url = $_GET['redirect_url'];
}

if (isset($_POST['createcomment'])) {
  if (empty($_POST['new_comment'])) {
    echo "empty comment";
  } else {
    $content = trim(htmlspecialchars($_POST['new_comment']));
    $post_id = $_POST['post_id'];
    $user_id = $_SESSION['user_id'];

    $sql = $conn->prepare('INSERT INTO comment(comment_content, user_id, post_id) VALUES (?, ?, ?)');
    $sql->bind_param('sii', $content, $user_id, $post_id);

    if ($sql->execute()) {
      echo "comment created successfully";
      header("Location: $redirect_url");
      exit();
    } else {
      echo "comment creation failed";
    }
  }
}
