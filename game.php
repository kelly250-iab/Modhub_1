<?php
$page_title = "ModHub | Home of Modded apks";
require_once 'header.php';

$db_file = 'database.json';
$db = ['games' => []];

if (file_exists($db_file)) {
    $db = json_decode(file_get_contents($db_file), true) ?: $db;
}

// Search and category filters
$search   = trim($_GET['search'] ?? '');
$category = trim($_GET['category'] ?? '');

// Get all unique game categories for filter tabs
$all_categories = [];
foreach ($db['games'] as $game) {
    $cat = trim($game['category'] ?? '');
    if ($cat && !in_array($cat, $all_categories)) {
        $all_categories[] = $cat;
    }
}
sort($all_categories);

// Filter games
$games = [];
foreach ($db['games'] as $game) {
    if ($search !== '' && stripos($game['name'], $search) === false && stripos($game['description'] ?? '', $search) === false) {
        continue;
    }
    if ($category !== '' && strcasecmp(trim($game['category'] ?? ''), $category) !== 0) {
        continue;
    }
    $games[] = $game;
}
?>

<!-- Page Hero Banner -->
<div class="page-hero games-hero">
    <div class="page-hero-content">
        <h1>🎮 Mod Games</h1>
        <p>Download premium modded Android games — unlimited money, unlocked characters, and more.</p>
    </div>
</div>

<div class="content-container">

    <!-- Category Filter Tabs -->
    <?php if (!empty($all_categories)): ?>
    <div class="category-tabs">
        <a href="game.php" class="cat-tab <?php echo $category === '' ? 'active' : ''; ?>">All</a>
        <?php foreach ($all_categories as $cat): ?>
            <a href="game.php?category=<?php echo urlencode($cat); ?>" class="cat-tab <?php echo strcasecmp($category, $cat) === 0 ? 'active' : ''; ?>">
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
                — <?php echo count($games); ?> game(s) found.
            </h2>
            <a href="game.php" class="btn btn-secondary btn-sm">Clear &times;</a>
        </div>
    <?php endif; ?>

    <!-- Games Grid -->
    <section class="section-container">
        <div class="section-header">
            <h2>All Games <span class="count-badge"><?php echo count($games); ?></span></h2>
        </div>

        <?php if (empty($games)): ?>
            <div class="empty-state">
                <div class="empty-icon">🎮</div>
                <h3>No Games Found</h3>
                <p>Try a different search term or category.</p>
                <a href="game.php" class="btn btn-primary">View All Games</a>
            </div>
        <?php else: ?>
            <div class="cards-grid">
                <?php foreach ($games as $game): ?>
                    <a href="download.php?id=<?php echo $game['id']; ?>&type=games" class="card-item">
                        <div class="card-icon-wrapper">
                            <img src="<?php echo htmlspecialchars($game['icon_url']); ?>" alt="" class="card-icon" onerror="this.src='https://placehold.co/100x100/2c2c2c/a2a2a2?text=Game'">
                        </div>
                        <div class="card-details">
                            <h3 class="card-title"><?php echo htmlspecialchars($game['name']); ?></h3>
                            <span class="card-category"><?php echo htmlspecialchars($game['category']); ?></span>
                            <div class="card-meta">
                                <span class="card-rating">⭐ <?php echo number_format($game['rating'], 1); ?></span>
                                <span class="card-version">v<?php echo htmlspecialchars($game['version']); ?></span>
                            </div>
                            <div class="card-mod"><?php echo htmlspecialchars($game['mod_features']); ?></div>
                            <div class="card-downloads">📥 <?php echo number_format($game['downloads'] ?? 0); ?> downloads</div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

</div>

<?php require_once 'footer.php'; ?>
