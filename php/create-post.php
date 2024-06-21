<?php
$redirect_url = 'index.php';
if (isset($_GET['redirect_url'])) {
  $redirect_url = $_GET['redirect_url'];
}

if (isset($_POST['create'])) {
  if (empty($_POST['new_post'])) {
    echo "empty post";
  } else {
    $content = trim(htmlspecialchars($_POST['new_post']));
    $sql = $conn->prepare('INSERT INTO post(post_content, user_id, post_date) VALUES(?,?,NOW())');
    $sql->bind_param('ss', $content, $_SESSION['user_id']);
    if ($sql->execute()) {
      echo "post created successfully";
      header("Location: $redirect_url");
      exit();
    } else {
      echo "post creation failed";
    }
  }
}
