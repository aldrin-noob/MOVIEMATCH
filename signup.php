<?php
session_start();
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $check = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($check);

    if ($result->num_rows > 0) {
        echo "<script>alert('Email already exists!'); window.location.href='login-signup.html';</script>";
    } else {
        
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (fullname, email, password) VALUES ('$fullname', '$email', '$hashed')";

        if ($conn->query($sql) === TRUE) {
            $_SESSION['user'] = $fullname;
            echo "<script>alert('Sign Up Successful!'); window.location.href='welcome.php';</script>";
        } else {
            echo "Error: " . $conn->error;
        }
    }
}
$conn->close();
?>


