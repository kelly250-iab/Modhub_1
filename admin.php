<?php
require_once 'admin_auth.php';

$db_file = 'database.json';
$message = '';
$error = '';

// Load database
$db = [];
if (file_exists($db_file)) {
    $db = json_decode(file_get_contents($db_file), true);
}

// Ensure proper keys exist
if (!isset($db['apps'])) $db['apps'] = [];
if (!isset($db['games'])) $db['games'] = [];
if (!isset($db['slides'])) $db['slides'] = [];
if (!isset($db['info'])) $db['info'] = [];
if (!isset($db['stats'])) {
    $db['stats'] = ['total_visits' => 0, 'total_duration_seconds' => 0, 'session_count' => 0];
}

// Handle password change
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'change_password') {
    $old_pw = $_POST['old_password'] ?? '';
    $new_pw = $_POST['new_password'] ?? '';
    $confirm_pw = $_POST['confirm_password'] ?? '';

    if (password_verify($old_pw, $db['admin']['password_hash'])) {
        if ($new_pw === $confirm_pw) {
            if (strlen($new_pw) >= 5) {
                $db['admin']['password_hash'] = password_hash($new_pw, PASSWORD_DEFAULT);
                file_put_contents($db_file, json_encode($db, JSON_PRETTY_PRINT));
                $message = 'Password changed successfully.';
            } else {
                $error = 'New password must be at least 5 characters.';
            }
        } else {
            $error = 'New passwords do not match.';
        }
    } else {
        $error = 'Incorrect old password.';
    }
}

// Handle delete action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete_item') {
    $item_id = $_POST['id'] ?? '';
    $item_type = $_POST['type'] ?? ''; // 'app' or 'game' or 'slide' or 'info'

    if ($item_id !== '' && in_array($item_type, ['apps', 'games', 'slides', 'info'])) {
        $found = false;
        foreach ($db[$item_type] as $key => $item) {
            if ($item['id'] == $item_id) {
                unset($db[$item_type][$key]);
                $db[$item_type] = array_values($db[$item_type]); // Re-index array
                $found = true;
                break;
            }
        }
        if ($found) {
            file_put_contents($db_file, json_encode($db, JSON_PRETTY_PRINT));
            $message = 'Item deleted successfully.';
        } else {
            $error = 'Item not found.';
        }
    }
}

// Process analytics
$total_visits = $db['stats']['total_visits'] ?? 0;
$session_count = $db['stats']['session_count'] ?? 0;
$total_duration = $db['stats']['total_duration_seconds'] ?? 0;
$avg_stay = 0;
if ($session_count > 0) {
    $avg_stay = round($total_duration / $session_count);
}
$avg_stay_formatted = floor($avg_stay / 60) . 'm ' . ($avg_stay % 60) . 's';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - apkhub Site</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
</head>
<body class="admin-dashboard-body">

    <div class="admin-wrapper">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <div class="admin-logo">
                <h2>apkhub<span>ADMIN</span></h2>
            </div>
            <!-- Mobile sidebar toggle -->
            <button id="admin-menu-toggle" class="hamburger" style="display:none;" aria-label="Toggle admin menu">
                <span></span><span></span><span></span>
            </button>
            <nav class="admin-nav">
                <a href="admin.php" class="active">Dashboard</a>
                <a href="add_game.php">Add Game</a>
                <a href="add_app.php">Add App</a>
                <a href="add_slide.php">Add Slide</a>
                <a href="add_info.php">Add Info/Article</a>
                <a href="index.php" target="_blank">View Site &nearr;</a>
                <hr class="nav-divider">
                <a href="logout.php" class="nav-logout">Logout</a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="admin-content">
            <header class="admin-header">
                <h1>Dashboard</h1>
                <div class="admin-user-info">
                    <span>Logged in as: <strong>admin</strong></span>
                </div>
            </header>

            <?php if ($message): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <!-- Stats Grid -->
            <section class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon visits-icon">👁</div>
                    <div class="stat-info">
                        <h3>Total Site Visits</h3>
                        <p class="stat-value"><?php echo number_format($total_visits); ?></p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon time-icon">⏱</div>
                    <div class="stat-info">
                        <h3>Avg. Stay Time</h3>
                        <p class="stat-value"><?php echo $avg_stay_formatted; ?></p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon items-icon">🎮</div>
                    <div class="stat-info">
                        <h3>Games & Apps</h3>
                        <p class="stat-value"><?php echo count($db['games']) + count($db['apps']); ?></p>
                    </div>
                </div>
            </section>

            <!-- Grid Layout for Tables & Forms -->
            <div class="dashboard-grids">
                
                <!-- Games and Apps Management -->
                <section class="admin-section manage-items-section">
                    <h2>Manage Games & Apps</h2>
                    <div class="table-container">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Icon</th>
                                    <th>Name</th>
                                    <th>Type</th>
                                    <th>Rating</th>
                                    <th>Downloads</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $all_items = [];
                                foreach ($db['games'] as $item) {
                                    $item['type_label'] = 'Game';
                                    $item['type_key'] = 'games';
                                    $all_items[] = $item;
                                }
                                foreach ($db['apps'] as $item) {
                                    $item['type_label'] = 'App';
                                    $item['type_key'] = 'apps';
                                    $all_items[] = $item;
                                }
                                
                                if (empty($all_items)): 
                                ?>
                                    <tr>
                                        <td colspan="6" class="text-center">No items added yet.</td>
                                    </tr>
                                <?php 
                                else:
                                    foreach ($all_items as $item):
                                ?>
                                    <tr>
                                        <td>
                                            <img src="<?php echo htmlspecialchars($item['icon_url']); ?>" alt="" class="table-icon" onerror="this.src='https://placehold.co/40x40/2c2c2c/a2a2a2?text=App'">
                                        </td>
                                        <td><strong><?php echo htmlspecialchars($item['name']); ?></strong></td>
                                        <td><span class="badge badge-info"><?php echo $item['type_label']; ?></span></td>
                                        <td>⭐ <?php echo number_format($item['rating'] ?? 0, 1); ?></td>
                                        <td>📥 <?php echo number_format($item['downloads'] ?? 0); ?></td>
                                        <td>
                                            <form action="admin.php" method="POST" onsubmit="return confirm('Are you sure you want to delete this?');" style="display:inline;">
                                                <input type="hidden" name="action" value="delete_item">
                                                <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                                                <input type="hidden" name="type" value="<?php echo $item['type_key']; ?>">
                                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php 
                                    endforeach; 
                                endif; 
                                ?>
                            </tbody>
                        </table>
                    </div>
                </section>

                <div class="secondary-grids">
                    <!-- Manage Slides -->
                    <section class="admin-section">
                        <h2>Slideshow Slides</h2>
                        <div class="table-container">
                            <table class="admin-table">
                                <thead>
                                    <tr>
                                        <th>Title</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($db['slides'])): ?>
                                        <tr>
                                            <td colspan="2" class="text-center">No slides.</td>
                                        </tr>
                                    <?php else: foreach ($db['slides'] as $slide): ?>
                                        <tr>
                                            <td><strong><?php echo htmlspecialchars($slide['title']); ?></strong></td>
                                            <td>
                                                <form action="admin.php" method="POST" onsubmit="return confirm('Delete this slide?');">
                                                    <input type="hidden" name="action" value="delete_item">
                                                    <input type="hidden" name="id" value="<?php echo $slide['id']; ?>">
                                                    <input type="hidden" name="type" value="slides">
                                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </section>

                    <!-- Manage Info -->
                    <section class="admin-section">
                        <h2>Information Articles</h2>
                        <div class="table-container">
                            <table class="admin-table">
                                <thead>
                                    <tr>
                                        <th>Title</th>
                                        <th>Category</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($db['info'])): ?>
                                        <tr>
                                            <td colspan="3" class="text-center">No articles.</td>
                                        </tr>
                                    <?php else: foreach ($db['info'] as $info): ?>
                                        <tr>
                                            <td><strong><?php echo htmlspecialchars($info['title']); ?></strong></td>
                                            <td><?php echo htmlspecialchars($info['category']); ?></td>
                                            <td>
                                                <form action="admin.php" method="POST" onsubmit="return confirm('Delete this article?');">
                                                    <input type="hidden" name="action" value="delete_item">
                                                    <input type="hidden" name="id" value="<?php echo $info['id']; ?>">
                                                    <input type="hidden" name="type" value="info">
                                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </section>

                    <!-- Change Password -->
                    <section class="admin-section password-section">
                        <h2>Change Admin Password</h2>
                        <form action="admin.php" method="POST" class="admin-form">
                            <input type="hidden" name="action" value="change_password">
                            <div class="form-group">
                                <label for="old_password">Old Password</label>
                                <input type="password" id="old_password" name="old_password" required>
                            </div>
                            <div class="form-group">
                                <label for="new_password">New Password</label>
                                <input type="password" id="new_password" name="new_password" required placeholder="Min 5 characters">
                            </div>
                            <div class="form-group">
                                <label for="confirm_password">Confirm New Password</label>
                                <input type="password" id="confirm_password" name="confirm_password" required>
                            </div>
                            <button type="submit" class="btn btn-primary">Update Password</button>
                        </form>
                    </section>
                </div>

            </div>
        </main>
    </div>

</body>
</html>
