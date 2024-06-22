<?php
// Connect database server
$conn = new mysqli("localhost", "root", "");
if ($conn->connect_error) {
    die("Could not connnect database" . $conn->connect_error);
}

$sql = "CREATE DATABASE IF NOT EXISTS  mechiconnect";
$conn->query($sql);

//Connect to MechiConnect
$conn = new mysqli("localhost", "root", "", "mechiconnect");
if ($conn->connect_error) {
    die("Could not connnect database" . $conn->connect_error);
}

//User Table
$sql = "CREATE TABLE IF NOT EXISTS  user(
    user_id int primary key Auto_increment,
    role VARCHAR(200),
    username varchar(200) unique not null,
    password varchar(200) not null,
    email varchar(200) unique not null,
    phone VARCHAR(20),
    address text,
    profile VARCHAR(2000) DEFAULT 'images/user.png',
    reg_date date);";

$conn->query($sql);


// Post Table
$sql = "CREATE TABLE IF NOT EXISTS  post(
    post_id int primary key Auto_increment,
    post_content text not null,
    post_up_votes decimal(10,0) DEFAULT 0,
    post_down_votes decimal(10,0) DEFAULT 0,
    isanonymous int DEFAULT 0,
    CHECK(isanonymous IN (0,1)),
    post_date timestamp,
    user_id int,
    foreign key(user_id) references user(user_id)
    );";

$conn->query($sql);

//Comment table
$sql = "CREATE TABLE IF NOT EXISTS  comment(
   comment_id int primary key auto_increment,
   comment_content text,
   comment_vote decimal(10,0),
   comment TIMESTAMP,
   post_id int,
   user_id int,
   foreign key(user_id) references user(user_id) ON DELETE CASCADE,
   foreign key(post_id) references post(post_id) ON DELETE CASCADE
   );";

$conn->query($sql);
