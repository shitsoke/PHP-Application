<?php
session_start();

if (!isset($_SESSION['user'])) {
    echo "Access denied. Please <a href='login.php'>login</a> first.";
    exit();
}

$userId = $_GET['user'] ?? null;

if ($userId != $_SESSION['user']['id']) {
    echo "You are not authorized to view this profile.";
    exit();
}

$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Profile</title>

    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">

            <div class="card shadow-sm">
                <div class="card-body">
                    <h3 class="card-title mb-4 text-center">Welcome, <?php echo htmlspecialchars($user['name']); ?>!</h3>

                    <ul class="list-group list-group-flush mb-4">
                        <li class="list-group-item"><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></li>
                    </ul>

                    <div class="d-grid">
                        <a href="logout.php" class="btn btn-danger">Logout</a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
