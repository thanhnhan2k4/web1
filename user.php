<?php
require_once 'include/DatabaseFunction.php';
session_start();

// Kiểm tra xem người dùng đã đăng nhập và có quyền không
if (!isset($_SESSION["Authorised"]) || $_SESSION["Authorised"] !== "Y" || 
   (!in_array($_SESSION["role"], ["user", "admin"]))) {
    header("Location: loginuser/loginuser.php");
    exit();
}

// Lấy danh sách user từ database
$users = alluser($pdo);
$totalusers = totaluser($pdo);

// Gán tiêu đề trang
$title = 'User List - ModuleHelper';

// Render HTML
ob_start();
include 'template/use.html.php'; // view bạn đã có
$output = ob_get_clean();

// Layout chuẩn
include 'template/layout.html.php';
?>
