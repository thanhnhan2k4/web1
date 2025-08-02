<?php
require 'login/check.php'; // Đảm bảo đúng đường dẫn

include '../include/DatabaseConnection.php';
include '../include/DatabaseFunction.php';

try {
    if (isset($_POST['id']) && is_numeric($_POST['id'])) {
        deletelistcontact($pdo, $_POST['id']);
        header('Location: listcontact.php');
        exit();
    } else {
        throw new Exception('Invalid ID');
    }
} catch (Exception $e) {
    $title = 'An error has occurred';
    $output = 'Unable to delete message: ' . $e->getMessage();
    include '../template/admin_layout.html.php';
}
