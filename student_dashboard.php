<?php
session_start();
if ($_SESSION['role'] != 'student') {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Welcome, <?php echo $_SESSION['username']; ?> 👩‍🎓</h1>
    <ul>
        <li><a href="view_profile.php">View Profile</a></li>
        <li><a href="view_grades.php">View Grades</a></li>
        <li><a href="view_attendance.php">View Attendance</a></li>
        <li><a href="register_supplementary.php">Register Supplementary</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</body>
</html>
