<?php
require "login/check.php";
try{
    include '../include/DatabaseConnection.php';
    include '../include/DatabaseFunction.php';
    deletemodule($pdo,$_POST['id']);


    header('location: module.php');
}catch(PDOException $e){
    $title = 'An error has occured';
    $output = 'Unable to connect to delete module: ' . $e->getMessage();
}
include '../template/admin_layout.html.php';