<?php
session_start();
include('Conn.php');

if (isset($_POST['submit'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    // Prepare the statement
    $sql = $conn->prepare('SELECT * FROM user WHERE email = ?');
    $sql->bind_param('s', $email);
    $sql->execute();
    $result = $sql->get_result();
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
        // Verify the password
        if (password_verify($password, $row['password'])) {
            $_SESSION['user'] = $row['username'];
            header('Location:index.php');
            exit();
        } else {
            echo "Incorrect email or password.";
        }
    } else {
        echo "Incorrect email or password.";
    }
}

if (isset($_POST['signup'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $password1 = $_POST['password1'];
    // $phone = $_POST['phone']; // Ensure this field exists in your form
    
    $checkUser = $conn->prepare('SELECT username FROM user WHERE username = ?');
    $checkUser->bind_param('s', $username);
    $checkUser->execute();
    $users = $checkUser->get_result();
    
    if ($users->num_rows > 0) {
        echo "Username taken";
    } else {
        if ($password == $password1) {
            $hashedPass = password_hash($password, PASSWORD_DEFAULT);
            $sql = $conn->prepare('INSERT INTO user(username, email, password) VALUES (?, ?, ?)');
            $sql->bind_param('sss', $username, $email, $hashedPass);
            
            if ($sql->execute()) {
                echo 'Account created successfully';
            } else {
                echo "Account creation failed: " . $sql->error;
            }
        } else {
            echo "Passwords don't match";
        }
    }
}
?>
