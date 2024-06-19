<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mechiconnect";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// sql to create table
$create_user_table_sql = "CREATE TABLE IF NOT EXISTS user(
    user_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(30) NOT NULL,
    password VARCHAR(60) NOT NULL,
    email VARCHAR(50),
    reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

if (!$conn->query($create_user_table_sql)) {
  echo "Error creating user table: " . $conn->error;
}

$create_post_table_sql = "CREATE TABLE IF NOT EXIST post(
    post_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    post_content TEXT NOT NULL,
    post_date TIMESTAMP,
    user_id INT
    )";

$conn->close();
