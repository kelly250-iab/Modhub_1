<?php
$db_file = 'database.json';
$db = ['apps' => [], 'games' => []];

if (file_exists($db_file)) {
    $db = json_decode(file_get_contents($db_file), true) ?: $db;
}

$id = $_GET['id'] ?? '';
$type = $_GET['type'] ?? ''; // 'apps' or 'games'

if (!in_array($type, ['apps', 'games'])) {
    header("Location: index.php");
    exit;
}

$item = null;
foreach ($db[$type] as $entry) {
    if ($entry['id'] == $id) {
        $item = $entry;
        break;
    }
}

if (!$item) {
    header("Location: index.php");
    exit;   
}

// Handle download count increment and redirect
if (isset($_GET['download']) && $_GET['download'] == 1) {
    foreach ($db[$type] as $key => $entry) {
        if ($entry['id'] == $id) {
            $db[$type][$key]['downloads'] = ($entry['downloads'] ?? 0) + 1;
            file_put_contents($db_file, json_encode($db, JSON_PRETTY_PRINT));
            break;
        }
    }
    // Redirect to actual APK
    header("Location: " . $item['apk_url']);
    exit;
}

$page_title = "Download " . $item['name'] . " (Mod " . $item['mod_features'] . ")";
require_once 'header.php';
?>

<div class="content-container">
    <div class="download-layout">
        
        <!-- Main details -->
        <div class="app-main-info">
            <div class="app-header-block">
                <img src="<?php echo htmlspecialchars($item['icon_url']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" class="app-detail-icon" onerror="this.src='https://placehold.co/120x120/2c2c2c/a2a2a2?text=App'">
                <div class="app-header-details">
                    <h1><?php echo htmlspecialchars($item['name']); ?></h1>
                    <div class="app-developer">Developer: <strong><?php echo htmlspecialchars($item['developer']); ?></strong></div>
                    <div class="app-category-badge">Category: <?php echo htmlspecialchars($item['category']); ?></div>
                    <div class="app-rating-stars">⭐ <?php echo number_format($item['rating'], 1); ?> (User Rating)</div>
                </div>
            </div>

            <!-- Spec Table -->
            <table class="specs-table">
                <tr>
                    <th>Version</th>
                    <td><?php echo htmlspecialchars($item['version']); ?></td>
                </tr>
                <tr>
                    <th>Features</th>
                    <td><span class="mod-highlight"><?php echo htmlspecialchars($item['mod_features']); ?></span></td>
                </tr>
                <tr>
                    <th>Downloads</th>
                    <td>📥 <?php echo number_format($item['downloads'] ?? 0); ?> downloads</td>
                </tr>
            </table>

            <!-- Description -->
            <div class="app-description">
                <h2>Description & Mod Features</h2>
                <div class="desc-content">
                    <?php echo nl2br(htmlspecialchars($item['description'])); ?>
                </div>
            </div>

            <!-- Screenshots Gallery -->
            <?php if (!empty($item['screenshots'])): ?>
                <div class="app-screenshots">
                    <h2>Screenshots</h2>
                    <div class="screenshots-gallery">
                        <?php foreach ($item['screenshots'] as $screenshot): ?>
                            <?php if (!empty($screenshot)): ?>
                                <div class="screenshot-card">
                                    <img src="<?php echo htmlspecialchars($screenshot); ?>" class="screenshot-img" alt="App Screenshot" onload="detectAspectRatio(this)">
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Download Action Area -->
            <div class="download-action-box" id="download-section">
                <h2>Download Area</h2>
                
                <!-- Step 1: Initial Click -->
                <div id="dl-pre-state">
                    <button class="btn btn-primary btn-lg btn-block" onclick="startDownloadTimer()">Download APK (v<?php echo htmlspecialchars($item['version']); ?>)</button>
                </div>

                <!-- Step 2: Countdown Timer -->
                <div id="dl-timer-state" style="display: none;">
                    <p>Your download is starting in...</p>
                    <div class="countdown-number" id="countdown-val">5</div>
                </div>

                <!-- Step 3: Direct Link Ready -->
                <div id="dl-ready-state" style="display: none;">
                    <a href="download.php?id=<?php echo $id; ?>&type=<?php echo $type; ?>&download=1" class="btn btn-primary btn-lg btn-block animate-pulse">
                        Download Now (Direct Link)
                    </a>
                </div>
            </div>

        </div>

        <!-- Sidebar / Recommended -->
        <aside class="app-sidebar-recs">
            <h2>Recommended for You</h2>
            <div class="recs-list">
                <?php
                $recs = array_merge($db['apps'] ?? [], $db['games'] ?? []);
                shuffle($recs);
                $shown = 0;
                foreach ($recs as $rec) {
                    if ($rec['id'] == $id) continue;
                    if ($shown >= 5) break;
                    $rec_type = in_array($rec, $db['games'] ?? []) ? 'games' : 'apps';
                ?>
                    <a href="download.php?id=<?php echo $rec['id']; ?>&type=<?php echo $rec_type; ?>" class="rec-item">
                        <img src="<?php echo htmlspecialchars($rec['icon_url']); ?>" alt="" class="rec-icon" onerror="this.src='https://placehold.co/50x50/2c2c2c/a2a2a2?text=App'">
                        <div class="rec-details">
                            <h4><?php echo htmlspecialchars($rec['name']); ?></h4>
                            <span>⭐ <?php echo number_format($rec['rating'], 1); ?></span>
                        </div>
                    </a>
                <?php
                    $shown++;
                }
                if ($shown === 0) {
                    echo "<p>No recommendations available.</p>";
                }
                ?>
            </div>
        </aside>

    </div>
</div>

<?php
require_once 'footer.php';
?>
