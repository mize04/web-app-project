<?php session_start();?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Login</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <div class="Log in-box">
<h2 color="white">Student Management Log in</h2>
<form action="authenticate.php" method="POST">
    <input type="text" name="username" placeholder="username" required><br>
    <input type="password" name="password" placeholder="password" required><br>
    <button type="submit"> Login</button>
</form>
<?php 
if (isset($_SESSION['error'])){
    echo "<p class='error'>". $_SESSION['error']. "</p>";
    unset($_SESSION['error']);
}
?>
        </div>
</body>
</html>