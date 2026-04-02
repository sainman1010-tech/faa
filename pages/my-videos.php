<?php
require_once __DIR__ . '/../includes/config.php';

// Giriş kontrolü
if (!isLoggedIn()) {
    header("Location: " . SITE_URL . "/pages/login.php");
    exit;
}

$currentPage = 'my-videos';
$pageTitle = 'Videolarım';

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';

// Kullanıcının videolarını getir
$stmt = $pdo->prepare("SELECT * FROM videos WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$videos = $stmt->fetchAll();
?>

<div class="content">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <h2>Videolarım</h2>
        <a href="<?php echo SITE_URL; ?>/pages/upload.php" class="auth-btn" style="display: inline-block; width: auto; padding: 10px 24px; text-decoration: none;">
            <i class="fas fa-plus"></i> Video Yükle
        </a>
    </div>
    
    <?php if (count($videos) == 0): ?>
        <div class="empty-state">
            <i class="fas fa-video"></i>
            <h3>Henüz video yüklemediniz</h3>
            <p>İlk videonuzu yükleyin ve kanalınızı büyütün.</p>
            <a href="<?php echo SITE_URL; ?>/pages/upload.php" class="auth-btn" style="display: inline-block; width: auto; margin-top: 24px; padding: 12px 32px;">Video Yükle</a>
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
                    <div class="video-details">
                        <h3 class="video-title"><?php echo sanitize($video['title']); ?></h3>
                        <div class="video-meta">
                            <div><?php echo formatViews($video['views_count']); ?> görüntüleme • <?php echo $video['likes_count']; ?> beğeni</div>
                            <div><?php echo $video['is_public'] ? 'Herkese açık' : 'Gizli'; ?> • <?php echo formatDate($video['created_at']); ?></div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>