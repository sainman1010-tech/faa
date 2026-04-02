<?php
require_once __DIR__ . '/../includes/config.php';

$currentPage = 'music';
$pageTitle = 'Müzik';

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';

// Müzik kategorisindeki videoları getir
$stmt = $pdo->prepare("SELECT v.*, u.username, u.avatar, u.channel_name 
                       FROM videos v 
                       JOIN users u ON v.user_id = u.id 
                       WHERE v.category = 'Müzik' AND v.is_public = 1 
                       ORDER BY v.views_count DESC");
$stmt->execute();
$videos = $stmt->fetchAll();
?>

<div class="content">
    <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 24px;">
        <i class="fas fa-music" style="font-size: 32px; color: #ff0000;"></i>
        <h2>Müzik</h2>
    </div>
    
    <?php if (count($videos) == 0): ?>
        <div class="empty-state">
            <i class="fas fa-music"></i>
            <h3>Henüz müzik videosu yok</h3>
            <p>Müzik kategorisindeki videolar burada görünecek.</p>
        </div>
    <?php else: ?>
        <div class="video-grid">
            <?php foreach ($videos as $video): ?>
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
                            </div>
                            <div><?php echo formatViews($video['views_count']); ?> görüntüleme</div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>