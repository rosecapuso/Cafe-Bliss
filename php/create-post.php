<?php
session_start();

if (isset($_POST['create'])) {
  if (empty($_POST['new_post'])) {
    echo "empty post";
  } else {
    $content = trim(htmlspecialchars($_POST['new_post']));
    $sql = $conn->prepare('INSERT INTO post(post_content, user_id) VALUES(?,?)');
    $sql->bind_param('ss', $content, $_SESSION['user_id']);
    if ($sql->execute()) {
      echo "post created succesfully";
      header("Location:index.php");
      exit();
    } else echo "post create failed";
  }
}
