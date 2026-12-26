<?php 
session_start();
$_SESSION["name"]="anand";
header("Location: index.php");
exit();
?>