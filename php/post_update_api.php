<?php
include("Conn.php");
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $post_id = $_GET['post_id'];
    $user_id = $_SESSION['user_id'];
    $new_content = $_POST['new_content'];

    // Prepare SQL statement to update post content
    $stmt = $conn->prepare("UPDATE post SET post_content = ? WHERE post_id = ? AND user_id = ?");
    $stmt->bind_param("sii", $new_content, $post_id, $user_id);

    // Execute the statement
    if ($stmt->execute()) {
        echo 'OK'; // Successful update
    } else {
        echo 'Failed'; // Update failed
    }
    $stmt->close(); // Close the prepared statement
}
?>

