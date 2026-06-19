<?php
$page_title = "Mod Apps - AN1 Clone";
require_once 'header.php';

$db_file = 'database.json';
$db = ['apps' => []];

if (file_exists($db_file)) {
    $db = json_decode(file_get_contents($db_file), true) ?: $db;
}

// Search and category filters
$search   = trim($_GET['search'] ?? '');
$category = trim($_GET['category'] ?? '');

// Get all unique app categories for filter tabs
$all_categories = [];
foreach ($db['apps'] as $app) {
    $cat = trim($app['category'] ?? '');
    if ($cat && !in_array($cat, $all_categories)) {
        $all_categories[] = $cat;
    }
}
sort($all_categories);

// Filter apps
$apps = [];
foreach ($db['apps'] as $app) {
    if ($search !== '' && stripos($app['name'], $search) === false && stripos($app['description'] ?? '', $search) === false) {
        continue;
    }
    if ($category !== '' && strcasecmp(trim($app['category'] ?? ''), $category) !== 0) {
        continue;
    }
    $apps[] = $app;
}
?>

<!-- Page Hero Banner -->
<div class="page-hero apps-hero">
    <div class="page-hero-content">
        <h1>📱 Mod Apps</h1>
        <p>Download premium unlocked Android apps — ad-free, all features enabled, no subscriptions needed.</p>
    </div>
</div>

<div class="content-container">

    <!-- Category Filter Tabs -->
    <?php if (!empty($all_categories)): ?>
    <div class="category-tabs">
        <a href="apps.php" class="cat-tab <?php echo $category === '' ? 'active' : ''; ?>">All</a>
        <?php foreach ($all_categories as $cat): ?>
            <a href="apps.php?category=<?php echo urlencode($cat); ?>" class="cat-tab <?php echo strcasecmp($category, $cat) === 0 ? 'active' : ''; ?>">
                <?php echo htmlspecialchars($cat); ?>
            </a>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- Active Search / Category indicator -->
    <?php if ($search !== '' || $category !== ''): ?>
        <div class="filter-header">
            <h2>
                Showing results
                <?php if ($category) echo " in <strong>" . htmlspecialchars($category) . "</strong>"; ?>
                <?php if ($search) echo " for <strong>&ldquo;" . htmlspecialchars($search) . "&rdquo;</strong>"; ?>
                — <?php echo count($apps); ?> app(s) found.
            </h2>
            <a href="apps.php" class="btn btn-secondary btn-sm">Clear &times;</a>
        </div>
    <?php endif; ?>

    <!-- Apps Grid -->
    <section class="section-container">
        <div class="section-header">
            <h2>All Apps <span class="count-badge"><?php echo count($apps); ?></span></h2>
        </div>

        <?php if (empty($apps)): ?>
            <div class="empty-state">
                <div class="empty-icon">📱</div>
                <h3>No Apps Found</h3>
                <p>Try a different search term or category.</p>
                <a href="apps.php" class="btn btn-primary">View All Apps</a>
            </div>
        <?php else: ?>
            <div class="cards-grid">
                <?php foreach ($apps as $app): ?>
                    <a href="download.php?id=<?php echo $app['id']; ?>&type=apps" class="card-item">
                        <div class="card-icon-wrapper">
                            <img src="<?php echo htmlspecialchars($app['icon_url']); ?>" alt="" class="card-icon" onerror="this.src='https://placehold.co/100x100/2c2c2c/a2a2a2?text=App'">
                        </div>
                        <div class="card-details">
                            <h3 class="card-title"><?php echo htmlspecialchars($app['name']); ?></h3>
                            <span class="card-category"><?php echo htmlspecialchars($app['category']); ?></span>
                            <div class="card-meta">
                                <span class="card-rating">⭐ <?php echo number_format($app['rating'], 1); ?></span>
                                <span class="card-version">v<?php echo htmlspecialchars($app['version']); ?></span>
                            </div>
                            <div class="card-mod"><?php echo htmlspecialchars($app['mod_features']); ?></div>
                            <div class="card-downloads">📥 <?php echo number_format($app['downloads'] ?? 0); ?> downloads</div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

</div>

<?php require_once 'footer.php'; ?>
