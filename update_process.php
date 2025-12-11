<?php

session_start();
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit;
}

include 'db.php';

$id = $_POST['id'];
$matric = $_POST['matric'];
$name = $_POST['name'];
$accessLevel = $_POST['accessLevel'];

$sql = "UPDATE users SET 
        matric='$matric', 
        name='$name', 
        accessLevel='$accessLevel' 
        WHERE id=$id";

if ($conn->query($sql)) {
    header("Location: user.php");
} else {
    echo "Error updating.";
}
?>
