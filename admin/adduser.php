<?php
require "login/check.php";
if(isset($_POST['name'])){
    try{
        include '../include/DatabaseConnection.php';
        include '../include/DatabaseFunction.php';
       insertuser($pdo,$_POST['name'],$_POST['email'],$_POST['password']);
       
       header('location: user.php');
    }catch (PDOException $e){
        $title = 'An error has occurred';
        $output = 'Database error: ' . $e->getMessage();
    }
}else{
    $title = 'Add a new user';
    ob_start();
    include '../template/adduser.html.php';
    $output = ob_get_clean();
}
include '../template/admin_layout.html.php';