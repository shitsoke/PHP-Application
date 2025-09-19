<?php
session_start();

// Load users from users.json
$usersFile = 'users.json';
if (!file_exists($usersFile)) {
    die("User database not found.");
}

$users = json_decode(file_get_contents($usersFile), true);

// Get POST data
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

// Authentication check
$authenticatedUser = null;

foreach ($users as $user) {
    if ($user['email'] === $email && $user['password'] === $password) {
        // Match found
        $authenticatedUser = $user;
        break;
    }
}

if ($authenticatedUser) {
    // Store user info in session
    $_SESSION['user'] = $authenticatedUser;

    // Redirect to profile page with GET parameter
    header("Location: profile.php?user=" . $authenticatedUser['id']);
    exit();
} else {
    // Login failed
    echo "<!DOCTYPE html>
    <html>
    <head>
        <title>Login Failed</title>
        <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>
    </head>
    <body class='bg-light'>
        <div class='container mt-5'>
            <div class='alert alert-danger text-center'>
                Invalid login credentials.<br>
                <a href='login.php' class='btn btn-outline-primary mt-3'>Try Again</a>
            </div>
        </div>
    </body>
    </html>";
}
?>
