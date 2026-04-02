<?php
require_once __DIR__ . '/includes/config.php';

// Videoları getir
$stmt = $pdo->query("SELECT v.*, u.username, u.avatar, u.channel_name 
                     FROM videos v 
                     JOIN users u ON v.user_id = u.id 
                     WHERE v.is_public = 1 
                     ORDER BY v.created_at DESC 
                     LIMIT 12");
$videos = $stmt->fetchAll();

// Shorts'ları getir
$stmt = $pdo->query("SELECT s.*, u.username, u.avatar, u.channel_name 
                     FROM shorts s 
                     JOIN users u ON s.user_id = u.id 
                     WHERE s.is_public = 1 
                     ORDER BY s.created_at DESC 
                     LIMIT 6");
$shorts = $stmt->fetchAll();

$currentPage = 'home';
$pageTitle = 'Ana Sayfa';
include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/sidebar.php';
?>

<div class="content">
    <!-- Category Pills -->
    <div class="category-bar">
        <button class="category-pill active">Tümü</button>
        <button class="category-pill">Oyun</button>
        <button class="category-pill">Müzik</button>
        <button class="category-pill">Canlı</button>
        <button class="category-pill">Futbol</button>
        <button class="category-pill">Komedi</button>
        <button class="category-pill">Programlama</button>
        <button class="category-pill">Yemek pişirme</button>
        <button class="category-pill">Son yüklenenler</button>
        <button class="category-pill">İzlenenler</button>
        <button class="category-pill">Yayın akışınıza göre</button>
    </div>
    
    <!-- Video Grid -->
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
    
    <!-- Shorts Section -->
    <div class="shorts-section">
        <div class="shorts-header">
            <i class="fas fa-bolt"></i>
            <h2>Shorts</h2>
        </div>
        <div class="shorts-grid">
            <?php foreach ($shorts as $short): ?>
            <div class="short-card" onclick="location.href='<?php echo SITE_URL; ?>/pages/shorts.php?s=<?php echo $short['id']; ?>'">
                <div class="short-thumbnail">
                    <img src="<?php echo SITE_URL; ?>/assets/uploads/thumbnails/<?php echo $short['thumbnail_path']; ?>" 
                         alt="<?php echo sanitize($short['title']); ?>">
                </div>
                <div class="short-info">
                    <h3 class="short-title"><?php echo sanitize($short['title']); ?></h3>
                    <div class="short-views"><?php echo formatViews($short['views_count']); ?> görüntüleme</div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>