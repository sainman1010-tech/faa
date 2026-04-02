<?php
require_once __DIR__ . '/../includes/config.php';

$channelId = isset($_GET['id']) ? intval($_GET['id']) : 0;

if (!$channelId && isLoggedIn()) {
    $channelId = $_SESSION['user_id'];
}

if (!$channelId) {
    header("Location: " . SITE_URL . "/index.php");
    exit;
}

// Kanal bilgilerini getir
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$channelId]);
$channel = $stmt->fetch();

if (!$channel) {
    header("Location: " . SITE_URL . "/index.php");
    exit;
}

// Kanalın videolarını getir
$stmt = $pdo->prepare("SELECT * FROM videos WHERE user_id = ? AND is_public = 1 ORDER BY created_at DESC");
$stmt->execute([$channelId]);
$videos = $stmt->fetchAll();

// Abonelik durumunu kontrol et
$isSubscribed = isLoggedIn() && $_SESSION['user_id'] != $channelId ? isSubscribed($_SESSION['user_id'], $channelId) : false;
$isOwnChannel = isLoggedIn() && $_SESSION['user_id'] == $channelId;

$currentPage = 'channel';
$pageTitle = $channel['channel_name'] ?: $channel['username'];
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>

<div class="content">
    <!-- Channel Header -->
    <div class="channel-header">
        <div class="channel-banner">
            <img src="<?php echo SITE_URL; ?>/assets/images/default-banner.jpg" alt="Banner">
        </div>
        <div class="channel-info-bar">
            <img src="<?php echo SITE_URL; ?>/assets/uploads/avatars/<?php echo $channel['avatar']; ?>" 
                 alt="<?php echo sanitize($channel['channel_name'] ?: $channel['username']); ?>" 
                 class="channel-avatar-large">
            <div class="channel-details-large">
                <h1><?php echo sanitize($channel['channel_name'] ?: $channel['username']); ?></h1>
                <p>@<?php echo sanitize($channel['username']); ?> • <?php echo formatViews($channel['subscribers_count']); ?> abone • <?php echo count($videos); ?> video</p>
            </div>
            <div class="channel-actions">
                <?php if ($isOwnChannel): ?>
                    <button class="action-btn" onclick="location.href='<?php echo SITE_URL; ?>/pages/upload.php'">
                        <i class="fas fa-video"></i>
                        <span>Video yükle</span>
                    </button>
                    <button class="action-btn" onclick="location.href='<?php echo SITE_URL; ?>/pages/upload-short.php'">
                        <i class="fas fa-bolt"></i>
                        <span>Short yükle</span>
                    </button>
                <?php elseif (isLoggedIn()): ?>
                    <button class="subscribe-btn <?php echo $isSubscribed ? 'subscribed' : ''; ?>" 
                            onclick="toggleSubscribe(<?php echo $channelId; ?>)">
                        <?php echo $isSubscribed ? 'Abone olundu' : 'Abone ol'; ?>
                    </button>
                <?php else: ?>
                    <a href="<?php echo SITE_URL; ?>/pages/login.php" class="subscribe-btn">Abone ol</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Channel Nav -->
    <div class="channel-nav">
        <a href="#" class="channel-nav-item active">Ana Sayfa</a>
        <a href="#" class="channel-nav-item">Videolar</a>
        <a href="#" class="channel-nav-item">Shorts</a>
        <a href="#" class="channel-nav-item">Canlı</a>
        <a href="#" class="channel-nav-item">Oynatma Listeleri</a>
        <a href="#" class="channel-nav-item">Topluluk</a>
    </div>
    
    <!-- Channel Content -->
    <?php if (count($videos) > 0): ?>
        <h3 style="margin: 24px 0 16px;">Videolar</h3>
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
                            <div><?php echo formatViews($video['views_count']); ?> görüntüleme • <?php echo formatDate($video['created_at']); ?></div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <i class="fas fa-video"></i>
            <h3>Henüz video yok</h3>
            <p>Bu kanal henüz video yüklemedi.</p>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>