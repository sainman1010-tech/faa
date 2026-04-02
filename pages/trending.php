<?php
require_once __DIR__ . '/../includes/config.php';

$currentPage = 'trending';
$pageTitle = 'Trendler';

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';

// Trend videoları getir (son 7 gün en çok izlenenler)
$stmt = $pdo->query("SELECT v.*, u.username, u.avatar, u.channel_name,
                     COUNT(DISTINCT wh.id) as recent_views
                     FROM videos v
                     JOIN users u ON v.user_id = u.id
                     LEFT JOIN watch_history wh ON v.id = wh.video_id 
                         AND wh.watched_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
                     WHERE v.is_public = 1
                     GROUP BY v.id
                     ORDER BY recent_views DESC, v.views_count DESC
                     LIMIT 20");
$trendingVideos = $stmt->fetchAll();
?>

<div class="content">
    <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 24px;">
        <i class="fas fa-fire" style="font-size: 32px; color: #ff0000;"></i>
        <h2>Trendler</h2>
    </div>
    
    <!-- Category Pills -->
    <div class="category-bar">
        <button class="category-pill active">Tümü</button>
        <button class="category-pill">Müzik</button>
        <button class="category-pill">Oyun</button>
        <button class="category-pill">Film</button>
    </div>
    
    <?php if (count($trendingVideos) == 0): ?>
        <div class="empty-state">
            <i class="fas fa-fire"></i>
            <h3>Henüz trend video yok</h3>
            <p>En popüler videolar burada görünecek.</p>
        </div>
    <?php else: ?>
        <div class="video-grid">
            <?php foreach ($trendingVideos as $index => $video): ?>
            <div class="video-card" onclick="location.href='<?php echo SITE_URL; ?>/pages/watch.php?v=<?php echo $video['id']; ?>'">
                <div style="position: absolute; top: 8px; left: 8px; background: rgba(0,0,0,0.8); color: white; padding: 4px 8px; border-radius: 4px; font-weight: bold; z-index: 10;">
                    #<?php echo $index + 1; ?>
                </div>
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