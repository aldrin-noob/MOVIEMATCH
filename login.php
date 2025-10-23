<?php
session_start();
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
    
        if (password_verify($password, $user['password'])) {
            $_SESSION['user'] = $user['fullname'];
            echo "<script>alert('Login Successful!'); window.location.href='welcome.php';</script>";
        } else {
            echo "<script>alert('Incorrect password!'); window.location.href='login-signup.html';</script>";
        }
    } else {
        echo "<script>alert('No account found with that email!'); window.location.href='login-signup.html';</script>";
    }
}
$conn->close();
?>
