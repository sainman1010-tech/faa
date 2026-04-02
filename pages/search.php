<?php
require_once __DIR__ . '/../includes/config.php';

$query = isset($_GET['q']) ? trim($_GET['q']) : '';
$results = [];

if (!empty($query)) {
    // Videolarda ara
    $stmt = $pdo->prepare("SELECT v.*, u.username, u.avatar, u.channel_name 
                           FROM videos v 
                           JOIN users u ON v.user_id = u.id 
                           WHERE (v.title LIKE ? OR v.description LIKE ?) AND v.is_public = 1 
                           ORDER BY v.views_count DESC");
    $searchTerm = "%$query%";
    $stmt->execute([$searchTerm, $searchTerm]);
    $results = $stmt->fetchAll();
}

$pageTitle = empty($query) ? 'Ara' : "'$query' için arama sonuçları";
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>

<div class="content">
    <?php if (empty($query)): ?>
        <div class="empty-state">
            <i class="fas fa-search"></i>
            <h3>Ne aramak istersiniz?</h3>
            <p>Videolar, kanallar ve daha fazlasını arayın.</p>
        </div>
    <?php elseif (count($results) == 0): ?>
        <div class="empty-state">
            <i class="fas fa-search"></i>
            <h3>Sonuç bulunamadı</h3>
            <p>"<?php echo sanitize($query); ?>" için sonuç bulunamadı.</p>
            <p>Farklı bir arama terimi deneyin.</p>
        </div>
    <?php else: ?>
        <h3 style="margin-bottom: 24px;">"<?php echo sanitize($query); ?>" için sonuçlar</h3>
        <div class="video-grid">
            <?php foreach ($results as $video): ?>
            <div class="video-card" onclick="location.href='<?php echo SITE_URL; ?>/pages/watch.php?v=<?php echo $video['id']; ?>'">
                <div class="video-thumbnail">
                    <img src="<?php echo SITE_URL; ?>/assets/uploads/thumbnails/<?php echo $video['thumbnail_path']; ?>" 
                         alt="<?php echo sanitize($video['title']); ?>">
                    <span class="video-duration"><?php echo formatDuration($video['duration']); ?></span>
                </div>
                <div class="video-info">
                    <img src="<?php echo SITE_URL; ?>/assets/uploads/avatars/<?php echo $video['avatar']; ?>" 
                         alt="<?php echo sanitize($video['channel_name'] ?: $video['username']); ?>" 
                         class="channel-avatar">
                    <div class="video-details">
                        <h3 class="video-title"><?php echo sanitize($video['title']); ?></h3>
                        <div class="video-meta">
                            <div class="channel-name">
                                <?php echo sanitize($video['channel_name'] ?: $video['username']); ?>
                                <i class="fas fa-check-circle verified-badge"></i>
                            </div>
                            <div><?php echo formatViews($video['views_count']); ?> görüntüleme • <?php echo formatDate($video['created_at']); ?></div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>