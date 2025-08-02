<?php

include 'include/DatabaseConnection.php';
include 'include/DatabaseFunction.php';
try{
    if(isset($_POST['id'])){
        updatequestion($pdo,$_POST['questiontext'],$_POST['id'],$_POST['module'],$_FILES['filetoUpload']['name']);
        include '../include/uploadfile.php';
        header('location: question.php');
    }else{
        $questions = getquestion($pdo,$_GET['id']);
        $title = 'Edit question';
        $modules = allmodule($pdo);

        ob_start();
        include 'template/editquestion.html.php';
        $output = ob_get_clean();
    }
}catch(PDOException $e){
    $title = 'error has occured';
    $output = 'Error editing question: ' . $e->getMessage();
}
include 'template/layout.html.php';