<?php
session_start();
if ($_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Welcome, <?php echo $_SESSION['username']; ?> 👨‍💼</h1>
    <ul>
        <li><a href="manage_students.php">Manage Students</a></li>
        <li><a href="manage_lecturers.php">Manage Lecturers</a></li>
        <li><a href="manage_courses.php">Manage Courses</a></li>
        <li><a href="view_reports.php">View Reports</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</body>
</html>
