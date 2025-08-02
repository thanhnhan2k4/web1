<?php
require "login/check.php";
try {
    include '../include/DatabaseConnection.php';
    include '../include/DatabaseFunction.php';

    $questions = allquestion($pdo);
    $title = 'Question List';
    $totalquestions = totalquestion($pdo);

    ob_start();
    include '../template/admin_question.html.php';
    $output = ob_get_clean();
} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Database error: ' . $e->getMessage();
}
include '../template/admin_layout.html.php';