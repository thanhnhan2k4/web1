<?php
require "login/check.php";
if(isset($_POST['name'])){
    try{
        include '../include/DatabaseConnection.php';
        include '../include/DatabaseFunction.php';

        insertmodule($pdo,$_POST['name']);
        header('location: module.php');
    }catch (PDOException $e){
        $title = 'An error has occurred';
        $output = 'Database error: ' . $e->getMessage();
    }
}else{
    $title = 'Add a new module';
    ob_start();
    include '../template/addmodule.html.php';
    $output = ob_get_clean();
}
include '../template/admin_layout.html.php';