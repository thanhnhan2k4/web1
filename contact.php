<?php
session_start(); // Đảm bảo có dòng này đầu file

require 'include/DatabaseConnection.php';
require 'include/DatabaseFunction.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userid = $_SESSION['userid'] ?? null;
    $messagetext = $_POST['messagetext'] ?? '';

    if ($userid && $messagetext) {
        insertmessage($pdo, $userid, $messagetext);
        $success = 'Message sent successfully!';
    } else {
        $error = 'Please login before sending.';
    }
}

$title = 'Contact Us';
ob_start();
include 'template/contact.html.php';
$output = ob_get_clean();

include 'template/layout.html.php';


