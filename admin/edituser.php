<?php
require "login/check.php";
include '../include/DatabaseConnection.php';
include '../include/DatabaseFunction.php';
try{
    if(isset($_POST['id'])){
        updateuser($pdo,$_POST['nametext'],$_POST['emailtext'],$_POST['id']);
        header('location: user.php');
    }else{
        $users = getuser($pdo,$_GET['id']);
        $title = 'Edit user';
       
        ob_start();
        include '../template/edituser.html.php';
        $output = ob_get_clean();
    }
}catch(PDOException $e){
    $title = 'error has occured';
    $output = 'Error editing user: ' . $e->getMessage();
}
        include '../template/admin_layout.html.php';