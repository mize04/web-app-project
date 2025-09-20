<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $password = $_POST['password'];

    // Generate hash
    $hash = password_hash($password, PASSWORD_DEFAULT);

    echo "<h3>Generated Hash:</h3>";
    echo "<p><b>Password:</b> " . htmlspecialchars($password) . "</p>";
    echo "<p><b>Hash:</b> " . $hash . "</p>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Password Hash Generator</title>
</head>
<body>
    <h2>Generate Password Hash</h2>
    <form method="POST">
        <label>Enter Password:</label>
        <input type="text" name="password" required>
        <button type="submit">Generate Hash</button>
    </form>
</body>
</html>
