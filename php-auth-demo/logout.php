<?php
session_start();

// End session
session_unset();
session_destroy();

// Remove cookie
setcookie("user_name", "", time() - 3600);

// Redirect to form
header("Location: form.php");
exit();
?>