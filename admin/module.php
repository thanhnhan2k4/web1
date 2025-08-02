<?php
require "login/check.php";
try {

    include '../include/DatabaseConnection.php';
    include '../include/DatabaseFunction.php';

    $modules = allmodule($pdo);
    $title = 'module';
    $totalmodule = totalmodule($pdo);
    
    ob_start();
    include '../template/module.html.php';
    $output = ob_get_clean();
} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Database error: ' . $e->getMessage();
}
include '../template/admin_layout.html.php';
