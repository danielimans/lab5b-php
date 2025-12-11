<?php
session_start();
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit;
}

include 'db.php';

$result = $conn->query("SELECT id, matric, name, accessLevel FROM users");
?>

<table border="1" cellpadding="10">
<tr>
    <th>Matric</th>
    <th>Name</th>
    <th>Access Level</th>
    <th>Actions</th>
</tr>

<?php while ($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?= $row['matric'] ?></td>
    <td><?= $row['name'] ?></td>
    <td><?= $row['accessLevel'] ?></td>
    <td>
        <a href="update.php?id=<?= $row['id'] ?>">Update</a> |
        <a href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Confirm delete?')">Delete</a>
    </td>
</tr>
<?php } ?>
</table>
