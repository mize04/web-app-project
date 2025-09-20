<?php
session_start();

if ($_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "student_management";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

$total_students = $conn->query("SELECT COUNT(*) as total FROM students")->fetch_assoc()['total'];
$total_lecturers = $conn->query("SELECT COUNT(*) as total FROM lecturers")->fetch_assoc()['total'];
$total_courses = $conn->query("SELECT COUNT(*) as total FROM courses")->fetch_assoc()['total'];

$supplementary = 0;
if ($conn->query("SHOW TABLES LIKE 'supplementary'")->num_rows > 0) {
    $supplementary = $conn->query("SELECT COUNT(*) as total FROM supplementary")->fetch_assoc()['total'];
}

$students = $conn->query("SELECT * FROM students");
$lecturers = $conn->query("SELECT * FROM lecturers");
$courses = $conn->query("SELECT * FROM courses");
?>
<!DOCTYPE html>
<html>
<head>
    <title>View Reports</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .container { width: 90%; margin: auto; margin-top: 40px; background: rgba(255,255,255,0.1); padding: 20px; border-radius: 10px; }
        h1 { text-align: center; }

        .stats { display: flex; justify-content: space-around; margin: 20px 0; }
        .card { background: #660018; color: white; padding: 20px; border-radius: 10px; width: 200px; text-align: center; box-shadow: 2px 2px 10px rgba(0,0,0,0.4); cursor: pointer; }

        .section { margin-top: 20px; }
        .section button { width: 100%; padding: 12px; background: #660018; color: white; font-size: 16px; border: none; border-radius: 8px; cursor: pointer; text-align: left; }
        .section button:hover { background: #a52a2a; }
        .content { display: none; margin-top: 10px; }

        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #fff; padding: 10px; text-align: center; }
        th { background: #660018; color: #fff; }
        a.back-link { display: block; margin-top: 20px; text-align: center; color: lightblue; }
    </style>
</head>
<body>
    <div class="container">
        <h1>📊 Reports Dashboard</h1>

        <div class="stats">
            <div class="card">👨‍🎓 Students <br><b><?= $total_students; ?></b></div>
            <div class="card">👨‍🏫 Lecturers <br><b><?= $total_lecturers; ?></b></div>
            <div class="card">📘 Courses <br><b><?= $total_courses; ?></b></div>
            <div class="card">📄 Supplementary <br><b><?= $supplementary; ?></b></div>
        </div>

        <!-- Collapsible Students -->
        <div class="section">
            <button onclick="toggleSection('students')">👨‍🎓 View Students</button>
            <div class="content" id="students">
                <table>
                    <tr><th>ID</th><th>Name</th><th>Reg No</th><th>Course</th></tr>
                    <?php while($row = $students->fetch_assoc()) { ?>
                        <tr>
                            <td><?= $row['id']; ?></td>
                            <td><?= $row['name']; ?></td>
                            <td><?= $row['regno']; ?></td>
                            <td><?= $row['course']; ?></td>
                        </tr>
                    <?php } ?>
                </table>
            </div>
        </div>

        <!-- Collapsible Lecturers -->
        <div class="section">
            <button onclick="toggleSection('lecturers')">👨‍🏫 View Lecturers</button>
            <div class="content" id="lecturers">
                <table>
                    <tr><th>ID</th><th>Name</th><th>Staff ID</th><th>Department</th></tr>
                    <?php while($row = $lecturers->fetch_assoc()) { ?>
                        <tr>
                            <td><?= $row['id']; ?></td>
                            <td><?= $row['name']; ?></td>
                            <td><?= $row['staff_id']; ?></td>
                            <td><?= $row['department']; ?></td>
                        </tr>
                    <?php } ?>
                </table>
            </div>
        </div>

        <!-- Collapsible Courses -->
        <div class="section">
            <button onclick="toggleSection('courses')">📘 View Courses</button>
            <div class="content" id="courses">
                <table>
                    <tr><th>ID</th><th>Course Code</th><th>Course Name</th><th>Lecturer</th></tr>
                    <?php while($row = $courses->fetch_assoc()) { ?>
                        <tr>
                            <td><?= $row['id']; ?></td>
                            <td><?= $row['course_code']; ?></td>
                            <td><?= $row['course_name']; ?></td>
                            <td><?= $row['lecturer']; ?></td>
                        </tr>
                    <?php } ?>
                </table>
            </div>
        </div>

        <a class="back-link" href="admin_dashboard.php">⬅ Back to Dashboard</a>
    </div>

    <script>
        function toggleSection(id) {
            let content = document.getElementById(id);
            if (content.style.display === "block") {
                content.style.display = "none";
            } else {
                content.style.display = "block";
            }
        }
    </script>
</body>
</html>
