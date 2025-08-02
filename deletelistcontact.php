<?php
require '../login/check.php';
include '../include/DatabaseConnection.php';
include '../include/DatabaseFunction.php';

if (isset($_POST['id'])) {
    deletelistcontact($pdo, $_POST['id']);
}

header('Location: listcontact.php');
