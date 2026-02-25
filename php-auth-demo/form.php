<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);

    // Validation
    if (!empty($name) && !empty($email)) {

        // Store in SESSION
        $_SESSION["name"] = $name;
        $_SESSION["email"] = $email;

        // Store name in COOKIE (86400 = 1 day)
        setcookie("user_name", $name, time() + 86400);

        // Return to dashboard
        header("Location: dashboard.php");
        exit();

    } else {
        $error = "All fields are required.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Form</title>
</head>
<body>

<h2>Login Form</h2>

<!-- Display error kung naa -->
<?php
if (isset($error)) {
    echo "<p style='color:red;'>$error</p>";
}
?>

<form method="POST" action="">
    <label>Name:</label><br>
    <input type="text" name="name" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <input type="submit" value="Submit">
</form>

</body>
</html>