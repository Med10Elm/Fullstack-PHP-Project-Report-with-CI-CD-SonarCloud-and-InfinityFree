<?php
require_once "../includes/functions.php";

$id = $_GET['id'];
deleteContact($id);
header("Location: index.php");
exit;
?>
