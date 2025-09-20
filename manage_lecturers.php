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

// Handle Add Lecturer
if (isset($_POST['add_lecturer'])) {
    $name = $_POST['name'];
    $staff_id = $_POST['staff_id'];
    $department = $_POST['department'];

    $sql = "INSERT INTO lecturers (name, staff_id, department) VALUES ('$name', '$staff_id', '$department')";
    if ($conn->query($sql) === TRUE) {
        echo "<p style='color: Mint Green'>✅ Lecturer added successfully!</p>";
    } else {
        echo "<p style='color: red;'>❌ Error: " . $conn->error . "</p>";
    }
}

// Handle Delete Lecturer
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $sql = "DELETE FROM lecturers WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        echo "<p style='color: yellow;'>⚠️ Lecturer deleted successfully!</p>";
    }
}

// Fetch Lecturers
$result = $conn->query("SELECT * FROM lecturers");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Lecturers</title>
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
        <h1>👨‍🏫 Manage Lecturers</h1>

        <!-- Add Lecturer Form -->
        <form method="POST">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="text" name="staff_id" placeholder="Staff ID" required>
            <input type="text" name="department" placeholder="Department" required>
            <button type="submit" name="add_lecturer">Add Lecturer</button>
        </form>

        <!-- Lecturers Table -->
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Staff ID</th>
                <th>Department</th>
                <th>Action</th>
            </tr>
            <?php while($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?= $row['id']; ?></td>
                <td><?= $row['name']; ?></td>
                <td><?= $row['staff_id']; ?></td>
                <td><?= $row['department']; ?></td>
                <td><a class="delete-btn" href="manage_lecturers.php?delete=<?= $row['id']; ?>" onclick="return confirm('Are you sure?')">Delete</a></td>
            </tr>
            <?php } ?>
        </table>

        <p><a href="admin_dashboard.php" style="color:beige;">⬅ Back to Dashboard</a></p>
    </div>
</body>
</html>
