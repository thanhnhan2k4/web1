<?php
require "login/check.php";
try{
    include '../include/DatabaseConnection.php';
    include '../include/DatabaseFunction.php';
    deleteuser($pdo,$_POST['id']);

    header('location: user.php');
}catch(PDOException $e){
    $title = 'An error has occured';
    $output = 'Unable to connect to delete user: ' . $e->getMessage();
}
include '../template/admin_layout.html.php';