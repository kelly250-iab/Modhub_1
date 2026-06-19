<?php
$page_title = "AN1 Clone - Free Modded Games & Apps";
require_once 'header.php';

$db_file = 'database.json';
$db = ['slides' => [], 'apps' => [], 'games' => [], 'info' => []];

if (file_exists($db_file)) {
    $db = json_decode(file_get_contents($db_file), true) ?: $db;
}

// Fetch query filters
$search = trim($_GET['search'] ?? '');
$category = trim($_GET['category'] ?? '');
$type = trim($_GET['type'] ?? ''); // 'apps' or 'games'

// Filter helper
function filter_items($items, $search, $category) {
    $filtered = [];
    foreach ($items as $item) {
        // Search filter
        if ($search !== '') {
            $name_match = stripos($item['name'], $search) !== false;
            $desc_match = stripos($item['description'] ?? '', $search) !== false;
            if (!$name_match && !$desc_match) {
                continue;
            }
        }
        // Category filter
        if ($category !== '') {
            if (strcasecmp($item['category'] ?? '', $category) !== 0) {
                continue;
            }
        }
        $filtered[] = $item;
    }
    return $filtered;
}

$filtered_games = [];
$filtered_apps = [];

if ($type === '' || $type === 'games') {
    $filtered_games = filter_items($db['games'] ?? [], $search, $category);
}
if ($type === '' || $type === 'apps') {
    $filtered_apps = filter_items($db['apps'] ?? [], $search, $category);
}

$is_filtered = ($search !== '' || $category !== '' || $type !== '');
?>

<!-- Hero Section / Slideshow -->
<?php if (!$is_filtered): ?>
    <?php if (!empty($db['slides'])): ?>
        <section class="hero-slideshow">
            <div class="slides-container">
                <?php foreach ($db['slides'] as $index => $slide): ?>
                    <div class="slide <?php echo $index === 0 ? 'active' : ''; ?>" style="background-image: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.85)), url('<?php echo htmlspecialchars($slide['image_url']); ?>')">
                        <div class="slide-content animate-fade-in">
                            <h2><?php echo htmlspecialchars($slide['title']); ?></h2>
                            <p><?php echo htmlspecialchars($slide['description']); ?></p>
                            <a href="<?php echo htmlspecialchars($slide['target_url']); ?>" class="btn btn-primary">Download Now &rarr;</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <?php if (count($db['slides']) > 1): ?>
                <button class="slide-control prev" onclick="moveSlide(-1)">&lsaquo;</button>
                <button class="slide-control next" onclick="moveSlide(1)">&rsaquo;</button>
            <?php endif; ?>
        </section>
    <?php else: ?>
        <section class="hero-fallback">
            <div class="hero-content">
                <h1>AN1 Android Mods</h1>
                <p>Get premium unlocked versions of your favorite apps and games with verified secure downloads.</p>
                <a href="#games-section" class="btn btn-primary">Browse Games</a>
            </div>
        </section>
    <?php endif; ?>
<?php endif; ?>

<div class="content-container">

    <!-- Active Filters Display -->
    <?php if ($is_filtered): ?>
        <div class="filter-header">
            <h2>
                Search Results 
                <?php if ($type) echo "in " . ucfirst($type); ?>
                <?php if ($category) echo " for Category: '" . htmlspecialchars($category) . "'"; ?>
                <?php if ($search) echo " for Query: '" . htmlspecialchars($search) . "'"; ?>
            </h2>
            <a href="index.php" class="btn btn-secondary btn-sm">Clear Filters &times;</a>
        </div>
    <?php endif; ?>

    <!-- Games Section -->
    <?php if ($type === '' || $type === 'games'): ?>
        <section class="section-container" id="games-section">
            <div class="section-header">
                <h2>🎮 Popular Mod Games</h2>
                <?php if (!$is_filtered): ?>
                    <a href="game.php" class="see-all">See All Games &rsaquo;</a>
                <?php endif; ?>
            </div>
            
            <?php if (empty($filtered_games)): ?>
                <p class="no-results">No games found matching your selection.</p>
            <?php else: ?>
                <div class="cards-grid">
                    <?php foreach ($filtered_games as $game): ?>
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
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    <?php endif; ?>

    <!-- Apps Section -->
    <?php if ($type === '' || $type === 'apps'): ?>
        <section class="section-container" id="apps-section">
            <div class="section-header">
                <h2>📱 Popular Mod Apps</h2>
                <?php if (!$is_filtered): ?>
                    <a href="apps.php" class="see-all">See All Apps &rsaquo;</a>
                <?php endif; ?>
            </div>

            <?php if (empty($filtered_apps)): ?>
                <p class="no-results">No apps found matching your selection.</p>
            <?php else: ?>
                <div class="cards-grid">
                    <?php foreach ($filtered_apps as $app): ?>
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
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    <?php endif; ?>

    <!-- Informations Section -->
    <?php if (!$is_filtered && !empty($db['info'])): ?>
        <section class="section-container info-section">
            <div class="section-header">
                <h2>ℹ️ Site Announcements & Guides</h2>
            </div>
            <div class="info-grid">
                <?php foreach (array_reverse($db['info']) as $article): ?>
                    <article class="info-card">
                        <?php if (!empty($article['cover_url'])): ?>
                            <div class="info-cover" style="background-image: url('<?php echo htmlspecialchars($article['cover_url']); ?>')"></div>
                        <?php endif; ?>
                        <div class="info-content">
                            <span class="info-tag"><?php echo htmlspecialchars($article['category']); ?></span>
                            <h3><?php echo htmlspecialchars($article['title']); ?></h3>
                            <div class="info-body"><?php echo $article['content']; ?></div>
                            <div class="info-footer-meta">Published: <?php echo date('M d, Y', $article['added_at'] ?? time()); ?></div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

</div>

<?php
require_once 'footer.php';
?>
