<?php
session_start();

// Only Admin can access
if ($_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "student_management";

// Connect to DB
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle Add Course
if (isset($_POST['add_course'])) {
    $course_code = $_POST['course_code'];
    $course_name = $_POST['course_name'];
    $lecturer = $_POST['lecturer'];

    $sql = "INSERT INTO courses (course_code, course_name, lecturer) 
            VALUES ('$course_code', '$course_name', '$lecturer')";
    if ($conn->query($sql) === TRUE) {
        echo "<p style='color: Mint green;'>✅ Course added successfully!</p>";
    } else {
        echo "<p style='color: red;'>❌ Error: " . $conn->error . "</p>";
    }
}

// Handle Delete Course
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $sql = "DELETE FROM courses WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        echo "<p style='color: yellow;'>⚠️ Course deleted successfully!</p>";
    }
}

// Fetch Courses
$result = $conn->query("SELECT * FROM courses");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Courses</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .container {
            width: 90%;
            margin: auto;
            margin-top: 40px;
            background: rgba(255, 255, 255, 0.1);
            padding: 20px;
            border-radius: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        table, th, td {
            border: 1px solid #fff;
        }

        th, td {
            padding: 10px;
            text-align: center;
        }

        th {
            background: #660018;
            color: #fff;
        }

        a.delete-btn {
            color: red;
            text-decoration: none;
            font-weight: bold;
        }

        form {
            margin-bottom: 20px;
        }

        input, button {
            padding: 8px;
            margin: 5px;
            border-radius: 5px;
            border: none;
        }

        button {
            background: #660018;
            color: #fff;
            cursor: pointer;
        }

        button:hover {
            background: #a52a2a;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📘 Manage Courses</h1>

        <!-- Add Course Form -->
        <form method="POST">
            <input type="text" name="course_code" placeholder="Course Code (e.g. CSC101)" required>
            <input type="text" name="course_name" placeholder="Course Name" required>
            <input type="text" name="lecturer" placeholder="Lecturer In-Charge" required>
            <button type="submit" name="add_course">Add Course</button>
        </form>

        <!-- Courses Table -->
        <table>
            <tr>
                <th>ID</th>
                <th>Course Code</th>
                <th>Course Name</th>
                <th>Lecturer</th>
                <th>Action</th>
            </tr>
            <?php while($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?= $row['id']; ?></td>
                <td><?= $row['course_code']; ?></td>
                <td><?= $row['course_name']; ?></td>
                <td><?= $row['lecturer']; ?></td>
                <td><a class="delete-btn" href="manage_courses.php?delete=<?= $row['id']; ?>" onclick="return confirm('Are you sure?')">Delete</a></td>
            </tr>
            <?php } ?>
        </table>

        <p><a href="admin_dashboard.php" style="color:beige;">⬅ Back to Dashboard</a></p>
    </div>
</body>
</html>
