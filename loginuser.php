<?php
session_start();
require 'include/DatabaseConnection.php';
require 'include/DatabaseFunction.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $user = getuserbyemail($pdo, $email);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['Authorised'] = 'Y';
        $_SESSION['userid'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['role'] = $user['role'];
        header('Location: index.php');
        exit();
    } else {
        $error = 'Email or password is incorrect';
    }
}

// gọi file giao diện HTML trong template
$title = 'Login';
ob_start();
include 'template/loginuser.html.php';  // đây là giao diện form
$output = ob_get_clean();
include 'template/layout.html.php';     // layout chuẩn của bạn
