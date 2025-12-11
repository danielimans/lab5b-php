<form action="register_process.php" method="POST">
    Matric: <input type="text" name="matric" required><br>
    Name: <input type="text" name="name" required><br>
    Password: <input type="password" name="password" required><br>
    Access Level:
    <select name="accessLevel">
        <option value="lecturer">Lecturer</option>
        <option value="student">Student</option>
    </select><br><br>

    <button type="submit">Register</button>
</form>
