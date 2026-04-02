<?php
require_once __DIR__ . '/../includes/config.php';

$currentPage = 'watch-later';
$pageTitle = 'Daha Sonra İzle';

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';

// Daha sonra izle listesini getir
$videos = [];
if (isLoggedIn()) {
    $stmt = $pdo->prepare("SELECT v.*, u.username, u.avatar, u.channel_name, wl.added_at 
                           FROM watch_later wl 
                           JOIN videos v ON wl.video_id = v.id 
                           JOIN users u ON v.user_id = u.id 
                           WHERE wl.user_id = ? 
                           ORDER BY wl.added_at DESC");
    $stmt->execute([$_SESSION['user_id']]);
    $videos = $stmt->fetchAll();
}
?>

<div class="content">
    <h2 style="margin-bottom: 24px;">Daha Sonra İzle</h2>
    
    <?php if (!isLoggedIn()): ?>
        <div class="empty-state">
            <i class="fas fa-clock"></i>
            <h3>Daha sonra izle listesini görmek için giriş yapın</h3>
            <p>Videoları daha sonra izlemek için kaydedin.</p>
            <a href="<?php echo SITE_URL; ?>/pages/login.php" class="auth-btn" style="display: inline-block; width: auto; margin-top: 24px; padding: 12px 32px;">Oturum Aç</a>
        </div>
    <?php elseif (count($videos) == 0): ?>
        <div class="empty-state">
            <i class="fas fa-clock"></i>
            <h3>Henüz video yok</h3>
            <p>Videoları daha sonra izlemek için kaydedin.</p>
            <a href="<?php echo SITE_URL; ?>/index.php" class="auth-btn" style="display: inline-block; width: auto; margin-top: 24px; padding: 12px 32px;">Keşfet</a>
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