<?php
session_start();
$_SESSION = []; 
session_unset();
session_destroy();
setcookie(session_name(), '', time() - 3600, '/'); // clear PHP session cookie

// Also clear returning_user cookie if needed
setcookie('returning_user', '', time() - 3600, '/');

header("Location: login.php");
exit();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logging Out - YoPHAM</title>
    <link rel="stylesheet" href="auth.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-header">
            <h2>Logging Out</h2>
            <p>Please wait while we sign you out safely<span class="loading"></span></p>
        </div>
    </div>
    <script>
        setTimeout(() => {
            window.location.href = 'login.php';
        }, 1500);
    </script>
</body>
</html>