<?php
session_start();              // Bắt đầu session

session_unset();              // Xoá toàn bộ biến session
session_destroy();            // Hủy session

header('Location: loginuser.php'); // Chuyển hướng về trang đăng nhập
exit();
