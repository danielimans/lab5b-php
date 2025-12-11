<?php
session_start();
if (!isset($_SESSION['matric'])) { header("Location: login.php"); exit; }

include 'db.php';
$id = $_GET['id'];

$result = $conn->query("SELECT * FROM users WHERE id=$id");
$user = $result->fetch_assoc();
?>

<form action="update_process.php" method="POST">
    <input type="hidden" name="id" value="<?= $id ?>">

    Matric: <input type="text" name="matric" value="<?= $user['matric'] ?>" required><br>
    Name: <input type="text" name="name" value="<?= $user['name'] ?>" required><br>
    Access Level:
    <select name="accessLevel">
        <option <?= $user['accessLevel']=='lecturer'?'selected':'' ?>>lecturer</option>
        <option <?= $user['accessLevel']=='student'?'selected':'' ?>>student</option>
    </select><br><br>

    <button type="submit">Update</button>
</form>
