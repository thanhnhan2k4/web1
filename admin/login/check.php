<?php
session_start();
if ($_SESSION["User"] != "Y") {
  header("Location: notuser.php");
}
?>
