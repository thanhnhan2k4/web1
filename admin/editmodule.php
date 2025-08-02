<?php
require "login/check.php";
include '../include/DatabaseConnection.php';
include '../include/DatabaseFunction.php';
try{
    if(isset($_POST['id'])){
        updatemodule($pdo,$_POST['nametext'],$_POST['id']);
        header('location: module.php');
    }else{
        $modules = getmodule($pdo,$_GET['id']);
        $title = 'Edit Module';

        ob_start();
        include '../template/editmodule.html.php';
        $output = ob_get_clean();
    }
}catch(PDOException $e){
    $title = 'error has occured';
    $output = 'Error editing category: ' . $e->getMessage();
}
include '../template/admin_layout.html.php';