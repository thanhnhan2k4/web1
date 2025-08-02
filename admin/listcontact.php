<?php
require "login/check.php";
try {
    include '../include/DatabaseConnection.php';
    include '../include/DatabaseFunction.php';

    $messages = allmessage($pdo);
    $title = 'Contact List';
    $totalmessages = totalmessage($pdo);
    
    ob_start();
    include '../template/listcontact.html.php';
    $output = ob_get_clean();
} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Database error: ' . $e->getMessage();
}
include '../template/admin_layout.html.php';