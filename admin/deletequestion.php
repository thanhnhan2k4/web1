<?php
require "login/check.php";
try{
    include '../include/DatabaseConnection.php';
    include '../include/DatabaseFunction.php';

    deletequestion($pdo,$_POST['id']);

    header('location: question.php');
}catch(PDOException $e){
    $title = 'An error has occured';
    $output = 'Unable to connect to delete question: ' . $e->getMessage();
}
include '../template/layout.html.php';
