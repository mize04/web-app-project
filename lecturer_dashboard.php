<?php
session_start();
if ($_SESSION['role'] != 'lecturer') {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Lecturer Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Welcome, <?php echo $_SESSION['username']; ?> 👨‍🏫</h1>
    <ul>
        <li><a href="enter_grades.php">Enter Grades</a></li>
        <li><a href="mark_attendance.php">Mark Attendance</a></li>
        <li><a href="view_students.php">View Students</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</body>
</html>
