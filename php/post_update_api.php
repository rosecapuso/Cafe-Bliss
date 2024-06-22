<?php
include ('Conn.php');

if (!isset($_POST['new_content']) || !isset($_GET['post_id'])) {
    echo "Invalid request.";
    exit;
}

$post_id = $_GET['post_id'];
$new_content = $conn->real_escape_string($_POST['new_content']);
$isanonymous = isset($_POST['isanonymous']) ? (int)$_POST['isanonymous'] : null;

if ($isanonymous === null) {
    $sql = "UPDATE post SET post_content='$new_content' WHERE post_id='$post_id'";
} else {
    $sql = "UPDATE post SET post_content='$new_content', isanonymous='$isanonymous' WHERE post_id='$post_id'";
}

if ($conn->query($sql) === TRUE) {
    echo "Post updated successfully";
} else {
    echo "Error updating post: " . $conn->error;
}

$conn->close();
