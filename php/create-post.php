<?php
if (isset($_POST['create'])) {
  if (empty($_POST['new_post'])) {
    echo "empty post";
  } else {
    $content = trim(htmlspecialchars($_POST['new_post']));
    $sql = $conn->prepare('INSERT INTO post(post_content, user_id, post_date) VALUES(?,?,NOW())');
    $sql->bind_param('ss', $content, $_SESSION['user_id']);
    if ($sql->execute()) {
      echo "post created successfully";
      header("Location: index.php");
      exit();
    } else {
      echo "post creation failed";
    }
  }
}
