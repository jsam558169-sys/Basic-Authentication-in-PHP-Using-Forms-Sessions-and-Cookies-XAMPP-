<?php
session_start();

// Login check
if (!isset($_SESSION["name"]) || !isset($_SESSION["email"])) {
    header("Location: form.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

<h2>Dashboard</h2>

<p>Welcome, <?php echo $_SESSION["name"]; ?>!</p>
<p>Your Email: <?php echo $_SESSION["email"]; ?></p>

<?php
// Display cookiemonsterrrrrrrr
if (isset($_COOKIE["user_name"])) {
    echo "<p>Cookie Value: " . $_COOKIE["user_name"] . "</p>";
}
?>

<br>
<a href="logout.php">Logout</a>

</body>
</html>