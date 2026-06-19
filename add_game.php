<?php
require_once 'admin_auth.php';

$db_file = 'database.json';
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $developer = trim($_POST['developer'] ?? '');
    $version = trim($_POST['version'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $mod_features = trim($_POST['mod_features'] ?? '');
    $icon_url = trim($_POST['icon_url'] ?? '');
    $apk_url = trim($_POST['apk_url'] ?? '');
    $rating = floatval($_POST['rating'] ?? 0);
    $description = trim($_POST['description'] ?? '');

    $screenshots = [
        trim($_POST['screenshot_1'] ?? ''),
        trim($_POST['screenshot_2'] ?? ''),
        trim($_POST['screenshot_3'] ?? ''),
        trim($_POST['screenshot_4'] ?? '')
    ];

    if ($name && $icon_url && $apk_url) {
        $db = [];
        if (file_exists($db_file)) {
            $db = json_decode(file_get_contents($db_file), true);
        }

        if (!isset($db['games'])) {
            $db['games'] = [];
        }

        $new_game = [
            'id' => uniqid(),
            'name' => $name,
            'developer' => $developer ?: 'Unknown',
            'version' => $version ?: '1.0',
            'category' => $category ?: 'General',
            'mod_features' => $mod_features ?: 'Mod Money',
            'icon_url' => $icon_url,
            'screenshots' => array_values(array_filter($screenshots)),
            'apk_url' => $apk_url,
            'rating' => $rating,
            'description' => $description,
            'downloads' => 0,
            'added_at' => time()
        ];

        $db['games'][] = $new_game;

        if (file_put_contents($db_file, json_encode($db, JSON_PRETTY_PRINT))) {
            header("Location: admin.php?msg=game_added");
            exit;
        } else {
            $error = 'Failed to write to database.';
        }
    } else {
        $error = 'Game Name, Icon URL, and APK URL are required fields.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Game - apkhub Admin</title>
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
            <button id="admin-menu-toggle" class="hamburger" style="display:none;" aria-label="Toggle admin menu">
                <span></span><span></span><span></span>
            </button>
            <nav class="admin-nav">
                <a href="admin.php">Dashboard</a>
                <a href="add_game.php" class="active">Add Game</a>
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
                <h1>Add New Game</h1>
            </header>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <section class="admin-section form-section-large">
                <form action="add_game.php" method="POST" class="admin-form-large">
                    <div class="form-row-two">
                        <div class="form-group">
                            <label for="name">Game Name *</label>
                            <input type="text" id="name" name="name" required placeholder="e.g. Subway Surfers">
                        </div>
                        <div class="form-group">
                            <label for="developer">Developer</label>
                            <input type="text" id="developer" name="developer" placeholder="e.g. SYBO Games">
                        </div>
                    </div>

                    <div class="form-row-three">
                        <div class="form-group">
                            <label for="version">Version</label>
                            <input type="text" id="version" name="version" placeholder="e.g. 3.15.0">
                        </div>
                        <div class="form-group">
                            <label for="category">Category</label>
                            <input type="text" id="category" name="category" placeholder="e.g. Arcade, Action">
                        </div>
                        <div class="form-group">
                            <label for="rating">Rating (0 - 5.0)</label>
                            <input type="number" id="rating" name="rating" min="0" max="5" step="0.1" value="4.5">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="mod_features">Mod Features</label>
                        <input type="text" id="mod_features" name="mod_features" placeholder="e.g. Unlimited Money, Keys, unlocked characters">
                    </div>

                    <div class="form-row-two">
                        <div class="form-group">
                            <label for="icon_url">Icon URL *</label>
                            <input type="url" id="icon_url" name="icon_url" required placeholder="https://example.com/icon.png">
                        </div>
                        <div class="form-group">
                            <label for="apk_url">APK Path/URL *</label>
                            <input type="url" id="apk_url" name="apk_url" required placeholder="https://example.com/game.apk">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Screenshots (Up to 4 online image URLs)</label>
                        <div class="form-grid-two">
                            <input type="url" name="screenshot_1" placeholder="Screenshot 1 URL" class="mb-2">
                            <input type="url" name="screenshot_2" placeholder="Screenshot 2 URL" class="mb-2">
                            <input type="url" name="screenshot_3" placeholder="Screenshot 3 URL" class="mb-2">
                            <input type="url" name="screenshot_4" placeholder="Screenshot 4 URL" class="mb-2">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" rows="6" placeholder="Describe the game, installation instructions, etc..."></textarea>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Add Game</button>
                        <a href="admin.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </section>
        </main>
    </div>

</body>
</html>
