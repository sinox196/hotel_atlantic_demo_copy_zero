<?php
include '../config.php';
$id = $_GET['id'];
$sql = "DELETE FROM meals WHERE id = $id";
mysqli_query($conn, $sql);
header("Location:meals.php");
?>