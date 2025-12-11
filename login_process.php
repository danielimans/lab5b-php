<?php
session_start();
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit;
}

include 'db.php';

$matric = $_POST['matric'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE matric='$matric'";
$result = $conn->query($sql);

if ($result->num_rows == 1) {
    $user = $result->fetch_assoc();

    if (password_verify($password, $user['password'])) {
        $_SESSION['matric'] = $user['matric'];
        $_SESSION['accessLevel'] = $user['accessLevel'];
        header("Location: user.php");
        exit;
    }
}

echo "Invalid login. <a href='login.php'>Try again</a>";
?>
