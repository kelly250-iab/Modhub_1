<?php
require_once 'admin_auth.php';

$db_file = 'database.json';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $image_url = trim($_POST['image_url'] ?? '');
    $target_url = trim($_POST['target_url'] ?? '');

    if ($title && $image_url) {
        $db = [];
        if (file_exists($db_file)) {
            $db = json_decode(file_get_contents($db_file), true);
        }

        if (!isset($db['slides'])) {
            $db['slides'] = [];
        }

        $new_slide = [
            'id' => uniqid(),
            'title' => $title,
            'description' => $description,
            'image_url' => $image_url,
            'target_url' => $target_url ?: '#',
            'added_at' => time()
        ];

        $db['slides'][] = $new_slide;

        if (file_put_contents($db_file, json_encode($db, JSON_PRETTY_PRINT))) {
            header("Location: admin.php?msg=slide_added");
            exit;
        } else {
            $error = 'Failed to write to database.';
        }
    } else {
        $error = 'Title and Banner Image URL are required fields.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Slide - apkhub Admin</title>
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
                <a href="add_game.php">Add Game</a>
                <a href="add_app.php">Add App</a>
                <a href="add_slide.php" class="active">Add Slide</a>
                <a href="add_info.php">Add Info/Article</a>
                <a href="index.php" target="_blank">View Site &nearr;</a>
                <hr class="nav-divider">
                <a href="logout.php" class="nav-logout">Logout</a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="admin-content">
            <header class="admin-header">
                <h1>Add Slideshow Banner</h1>
            </header>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <section class="admin-section form-section-medium">
                <form action="add_slide.php" method="POST" class="admin-form">
                    <div class="form-group">
                        <label for="title">Slide Title *</label>
                        <input type="text" id="title" name="title" required placeholder="e.g. Minecraft Mod Download">
                    </div>

                    <div class="form-group">
                        <label for="description">Subtitle / Brief Description</label>
                        <input type="text" id="description" name="description" placeholder="e.g. Download the latest version with free skins unlocked.">
                    </div>

                    <div class="form-group">
                        <label for="image_url">Banner Image URL *</label>
                        <input type="url" id="image_url" name="image_url" required placeholder="https://example.com/slide-banner.jpg">
                    </div>

                    <div class="form-group">
                        <label for="target_url">Target Redirect Link</label>
                        <input type="text" id="target_url" name="target_url" placeholder="e.g. download.php?id=648f5&type=games">
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Add Slide</button>
                        <a href="admin.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </section>
        </main>
    </div>

</body>
</html>
