<?php
require_once 'admin_auth.php';

$db_file = 'database.json';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $cover_url = trim($_POST['cover_url'] ?? '');

    if ($title && $content) {
        $db = [];
        if (file_exists($db_file)) {
            $db = json_decode(file_get_contents($db_file), true);
        }

        if (!isset($db['info'])) {
            $db['info'] = [];
        }

        $new_info = [
            'id' => uniqid(),
            'title' => $title,
            'category' => $category ?: 'General',
            'content' => $content,
            'cover_url' => $cover_url,
            'added_at' => time()
        ];

        $db['info'][] = $new_info;

        if (file_put_contents($db_file, json_encode($db, JSON_PRETTY_PRINT))) {
            header("Location: admin.php?msg=info_added");
            exit;
        } else {
            $error = 'Failed to write to database.';
        }
    } else {
        $error = 'Title and Content are required fields.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Info Article - apkhub Admin</title>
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
                <a href="add_slide.php">Add Slide</a>
                <a href="add_info.php" class="active">Add Info/Article</a>
                <a href="index.php" target="_blank">View Site &nearr;</a>
                <hr class="nav-divider">
                <a href="logout.php" class="nav-logout">Logout</a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="admin-content">
            <header class="admin-header">
                <h1>Add Info Article / News</h1>
            </header>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <section class="admin-section form-section-large">
                <form action="add_info.php" method="POST" class="admin-form-large">
                    <div class="form-row-two">
                        <div class="form-group">
                            <label for="title">Article Title *</label>
                            <input type="text" id="title" name="title" required placeholder="e.g. How to install APK on Android">
                        </div>
                        <div class="form-group">
                            <label for="category">Category / Tag</label>
                            <input type="text" id="category" name="category" placeholder="e.g. Guide, News, FAQ">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="cover_url">Cover Image URL (Optional)</label>
                        <input type="url" id="cover_url" name="cover_url" placeholder="https://example.com/article-cover.jpg">
                    </div>

                    <div class="form-group">
                        <label for="content">Article Content (HTML allowed) *</label>
                        <textarea id="content" name="content" rows="12" required placeholder="Write details here. You can use standard HTML formatting tags like <p>, <ul>, <strong>, etc."></textarea>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Publish Article</button>
                        <a href="admin.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </section>
        </main>
    </div>

</body>
</html>
