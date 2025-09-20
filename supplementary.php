<?php
session_start();

// Only Students can access
if ($_SESSION['role'] != 'student') {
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

// Get logged in student info
$student_id = $_SESSION['user_id'];

// Handle Registration
if (isset($_POST['register_supp'])) {
    $course_id = $_POST['course_id'];

    $sql = "INSERT INTO supplementary (student_id, course_id) VALUES ('$student_id', '$course_id')";
    if ($conn->query($sql) === TRUE) {
        echo "<p style='color: lightgreen;'>✅ Supplementary registered successfully!</p>";
    } else {
        echo "<p style='color: red;'>❌ Error: " . $conn->error . "</p>";
    }
}

// Fetch available courses
$courses = $conn->query("SELECT * FROM courses");

// Fetch student supplementary records
$supps = $conn->query("SELECT s.id, c.course_code, c.course_name 
                       FROM supplementary s 
                       JOIN courses c ON s.course_id = c.id 
                       WHERE s.student_id = $student_id");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Supplementary Registration</title>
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

        h1 {
            text-align: center;
        }

        form {
            text-align: center;
            margin-bottom: 20px;
        }

        select, button {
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

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }

        th, td {
            border: 1px solid #fff;
            padding: 10px;
            text-align: center;
        }

        th {
            background: #660018;
            color: #fff;
        }

        a.back-link {
            display: block;
            margin-top: 20px;
            text-align: center;
            color: lightblue;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📝 Supplementary Registration</h1>

        <!-- Registration Form -->
        <form method="POST">
            <select name="course_id" required>
                <option value="">-- Select Course --</option>
                <?php while ($row = $courses->fetch_assoc()) { ?>
                    <option value="<?= $row['id']; ?>"><?= $row['course_code']; ?> - <?= $row['course_name']; ?></option>
                <?php } ?>
            </select>
            <button type="submit" name="register_supp">Register</button>
        </form>

        <!-- Registered Supplementaries -->
        <h2>Your Supplementary Exams</h2>
        <table>
            <tr><th>ID</th><th>Course Code</th><th>Course Name</th></tr>
            <?php while ($row = $supps->fetch_assoc()) { ?>
                <tr>
                    <td><?= $row['id']; ?></td>
                    <td><?= $row['course_code']; ?></td>
                    <td><?= $row['course_name']; ?></td>
                </tr>
            <?php } ?>
        </table>

        <a class="back-link" href="student_dashboard.php">⬅ Back to Dashboard</a>
    </div>
</body>
</html>
