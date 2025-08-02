<?php
require '../login/check.php';
include '../include/DatabaseConnection.php';
include '../include/DatabaseFunction.php';

try {
    $messages = allmessage($pdo);
    $title = 'Contact Messages';

    ob_start();
    include '../template/listcontact.html.php';
    $output = ob_get_clean();
} catch (PDOException $e) {
    $title = 'Error';
    $output = 'Database error: ' . $e->getMessage();
}

include '../template/admin_layout.html.php';
