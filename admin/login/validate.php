<?php
$ActualPassword = "1";
if ($_POST["password"] == $ActualPassword) {
  session_start();
  $_SESSION["User"] = "Y";
  header("Location:../user.php");
} else {
  header("Location:wrongpassword.php");
}
