<?php
session_start();

$db_file = 'database.json';
$error = '';

if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: admin.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (file_exists($db_file)) {
        $db = json_decode(file_get_contents($db_file), true);
        if ($db && isset($db['admin'])) {
            $admin_user = $db['admin']['username'];
            $admin_hash = $db['admin']['password_hash'];

            if ($username === $admin_user && password_verify($password, $admin_hash)) {
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['last_activity'] = time();
                header("Location: admin.php");
                exit;
            } else {
                $error = 'Invalid username or password.';
            }
        } else {
            $error = 'Database configuration error.';
        }
    } else {
        $error = 'Database file missing.';
    }
}

$expired = isset($_GET['expired']) && $_GET['expired'] == 1;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - apkhub Site</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
</head>
<body class="admin-body">
    <div class="login-container">
        <div class="login-card">
            <div class="login-logo">
                <h1>apkhub<span>ADMIN</span></h1>
            </div>
            
            <?php if ($expired): ?>
                <div class="alert alert-warning">Your session expired due to inactivity. Please login again.</div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form action="login.php" method="POST" class="login-form">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required autocomplete="username" placeholder="Enter username">
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required autocomplete="current-password" placeholder="Enter password">
                </div>
                <button type="submit" class="btn btn-primary btn-block">Login</button>
            </form>
            <div class="login-footer">
                <a href="index.php">&larr; Back to Homepage</a>
            </div>
        </div>
    </div>
</body>
</html>
