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
    $isanonymous = isset($_POST['isanonymous']) ? 1 : 0;
    $sql = $conn->prepare('INSERT INTO post(post_content, user_id, isanonymous, post_date) VALUES (?, ?, ?, NOW())');
    
    $sql->bind_param('sii', $content, $_SESSION['user_id'], $isanonymous);

    if ($sql->execute()) {
      echo "post created successfully";
      header("Location: $redirect_url");
      exit();
    } else {
      echo "post creation failed";
    }
  }
}
