<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$is_admin = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;

// Gather dynamic categories
$header_categories = [];
if (file_exists('database.json')) {
    $header_db = json_decode(file_get_contents('database.json'), true);
    if ($header_db) {
        $all_items = array_merge($header_db['apps'] ?? [], $header_db['games'] ?? []);
        foreach ($all_items as $item) {
            if (!empty($item['category'])) {
                $trimmed_cat = trim($item['category']);
                if (!in_array($trimmed_cat, $header_categories)) {
                    $header_categories[] = $trimmed_cat;
                }
            }
        }
    }
}
sort($header_categories);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? htmlspecialchars($page_title) . " - apkhub" : "apkhub - Download Modded Games & Apps"; ?></title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/x-icon" href="junior_hacks.ico">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <header class="site-header">
        <div class="header-container">
            <!-- Logo -->
            <a href="index.php" class="site-logo">
                Mod<span>Hub</span>
            </a>

            <!-- Search Bar -->
            <form action="index.php" method="GET" class="header-search">
                <input type="text" name="search" placeholder="Search games & apps..." value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
                <button type="submit" class="search-btn">🔍</button>
            </form>

            <!-- Hamburger Button (mobile) -->
            <button class="hamburger" id="hamburger-btn" aria-label="Toggle navigation">
                <span></span><span></span><span></span>
            </button>

            <!-- Navigation Links -->
            <nav class="site-nav" id="site-nav">
                <a href="index.php" class="nav-link">Home</a>
                <div class="nav-dropdown">
                    <span class="nav-link dropdown-toggle">Categories &#9663;</span>
                    <div class="dropdown-menu">
                        <?php if (empty($header_categories)): ?>
                            <a href="#">No categories</a>
                        <?php else: foreach ($header_categories as $cat): ?>
                            <a href="index.php?category=<?php echo urlencode($cat); ?>"><?php echo htmlspecialchars($cat); ?></a>
                        <?php endforeach; endif; ?>
                    </div>
                </div>
                <a href="apps.php" class="nav-link">Apps</a>
                <a href="game.php" class="nav-link">Games</a>
                <!-- Mobile-only: admin link inside drawer -->
                <div class="mobile-nav-admin">
                    <?php if ($is_admin): ?>
                        <a href="admin.php" class="btn btn-primary" style="width:100%;text-align:center;">Dashboard</a>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-secondary" style="width:100%;text-align:center;">Admin Login</a>
                    <?php endif; ?>
                </div>
            </nav>

            <!-- Mobile Overlay -->
            <div class="mobile-nav-overlay" id="mobile-overlay"></div>

            <!-- Admin Action Button (desktop) -->
            <div class="header-actions">
                <?php if ($is_admin): ?>
                    <a href="admin.php" class="btn btn-primary btn-nav">Dashboard</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-secondary btn-nav">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </header>
    <div class="main-wrapper">
