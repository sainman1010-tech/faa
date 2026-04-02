<?php
require_once __DIR__ . '/../includes/config.php';

$currentPage = 'playlists';
$pageTitle = 'Oynatma Listeleri';

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';

// Oynatma listelerini getir
$playlists = [];
if (isLoggedIn()) {
    $stmt = $pdo->prepare("SELECT p.*, COUNT(pv.id) as video_count 
                           FROM playlists p 
                           LEFT JOIN playlist_videos pv ON p.id = pv.playlist_id 
                           WHERE p.user_id = ? 
                           GROUP BY p.id 
                           ORDER BY p.created_at DESC");
    $stmt->execute([$_SESSION['user_id']]);
    $playlists = $stmt->fetchAll();
}
?>

<div class="content">
    <h2 style="margin-bottom: 24px;">Oynatma Listeleri</h2>
    
    <?php if (!isLoggedIn()): ?>
        <div class="empty-state">
            <i class="fas fa-play-circle"></i>
            <h3>Oynatma listelerinizi görmek için giriş yapın</h3>
            <p>Videoları oynatma listelerine ekleyin ve düzenleyin.</p>
            <a href="<?php echo SITE_URL; ?>/pages/login.php" class="auth-btn" style="display: inline-block; width: auto; margin-top: 24px; padding: 12px 32px;">Oturum Aç</a>
        </div>
    <?php elseif (count($playlists) == 0): ?>
        <div class="empty-state">
            <i class="fas fa-play-circle"></i>
            <h3>Henüz oynatma listeniz yok</h3>
            <p>Videoları oynatma listelerine ekleyin.</p>
            <a href="<?php echo SITE_URL; ?>/index.php" class="auth-btn" style="display: inline-block; width: auto; margin-top: 24px; padding: 12px 32px;">Keşfet</a>
        </div>
    <?php else: ?>
        <div class="video-grid">
            <?php foreach ($playlists as $playlist): ?>
            <div class="video-card">
                <div class="video-thumbnail" style="display: flex; align-items: center; justify-content: center; background: var(--bg-tertiary);">
                    <i class="fas fa-play-circle" style="font-size: 48px; color: var(--text-secondary);"></i>
                    <span class="video-duration"><?php echo $playlist['video_count']; ?> video</span>
                </div>
                <div class="video-info">
                    <div class="video-details">
                        <h3 class="video-title"><?php echo sanitize($playlist['name']); ?></h3>
                        <div class="video-meta">
                            <div><?php echo $playlist['is_public'] ? 'Herkese açık' : 'Gizli'; ?></div>
                            <div>Oluşturulma: <?php echo formatDate($playlist['created_at']); ?></div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>