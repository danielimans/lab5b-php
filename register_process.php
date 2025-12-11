<?php

session_start();
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit;
}

include 'db.php';

$matric = $_POST['matric'];
$name = $_POST['name'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$accessLevel = $_POST['accessLevel'];

$sql = "INSERT INTO users (matric, name, password, accessLevel)
        VALUES ('$matric', '$name', '$password', '$accessLevel')";

if ($conn->query($sql)) {
    echo "Registration successful! <a href='login.php'>Login</a>";
} else {
    echo "Error: " . $conn->error;
}
?>
