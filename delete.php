<?php
session_start();
if (!isset($_SESSION['matric'])) { header("Location: login.php"); exit; }

include 'db.php';

$id = $_GET['id'];

$conn->query("DELETE FROM users WHERE id=$id");
header("Location: user.php");
?>
