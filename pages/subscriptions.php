<?php
require_once __DIR__ . '/../includes/config.php';

$currentPage = 'subscriptions';
$pageTitle = 'Abonelikler';

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';

// Aboneliklerden videoları getir
$videos = [];
if (isLoggedIn()) {
    $stmt = $pdo->prepare("SELECT v.*, u.username, u.avatar, u.channel_name 
                           FROM videos v 
                           JOIN users u ON v.user_id = u.id 
                           JOIN subscriptions s ON v.user_id = s.channel_id 
                           WHERE s.subscriber_id = ? AND v.is_public = 1 
                           ORDER BY v.created_at DESC");
    $stmt->execute([$_SESSION['user_id']]);
    $videos = $stmt->fetchAll();
}
?>

<div class="content">
    <h2 style="margin-bottom: 24px;">Abonelikler</h2>
    
    <?php if (!isLoggedIn()): ?>
        <div class="empty-state">
            <i class="fas fa-users"></i>
            <h3>Aboneliklerinizi görmek için giriş yapın</h3>
            <p>Abone olduğunuz kanalların en yeni videolarını burada görün.</p>
            <a href="<?php echo SITE_URL; ?>/pages/login.php" class="auth-btn" style="display: inline-block; width: auto; margin-top: 24px; padding: 12px 32px;">Oturum Aç</a>
        </div>
    <?php elseif (count($videos) == 0): ?>
        <div class="empty-state">
            <i class="fas fa-users"></i>
            <h3>Henüz abone değilsiniz</h3>
            <p>İlginizi çeken kanallara abone olun ve en yeni videolarını burada görün.</p>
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