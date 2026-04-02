<?php
require_once __DIR__ . '/../includes/config.php';

// Belirli bir short mu izleniyor?
$shortId = isset($_GET['s']) ? intval($_GET['s']) : 0;

if ($shortId) {
    // Tek short görüntüleme
    $stmt = $pdo->prepare("SELECT s.*, u.username, u.avatar, u.channel_name, u.id as channel_id, u.subscribers_count 
                           FROM shorts s 
                           JOIN users u ON s.user_id = u.id 
                           WHERE s.id = ? AND s.is_public = 1");
    $stmt->execute([$shortId]);
    $currentShort = $stmt->fetch();
    
    if (!$currentShort) {
        header("Location: " . SITE_URL . "/pages/shorts.php");
        exit;
    }
    
    // Diğer shorts'ları getir
    $stmt = $pdo->query("SELECT s.*, u.username, u.avatar, u.channel_name 
                         FROM shorts s 
                         JOIN users u ON s.user_id = u.id 
                         WHERE s.id != $shortId AND s.is_public = 1 
                         ORDER BY RAND() 
                         LIMIT 10");
    $otherShorts = $stmt->fetchAll();
    
    $likeStatus = isLoggedIn() ? getLikeStatus($_SESSION['user_id'], null, $shortId) : null;
    $isSubscribed = isLoggedIn() ? isSubscribed($_SESSION['user_id'], $currentShort['channel_id']) : false;
    
    $pageTitle = $currentShort['title'];
    include __DIR__ . '/../includes/header.php';
    ?>
    
    <div class="shorts-player-container">
        <div class="shorts-player">
            <video controls autoplay loop onplay="recordView(<?php echo $shortId; ?>, 'short')">
                <source src="<?php echo SITE_URL; ?>/assets/uploads/shorts/<?php echo $currentShort['video_path']; ?>" type="video/mp4">
            </video>
            
            <div class="shorts-actions">
                <button class="short-action <?php echo $likeStatus == 'like' ? 'active' : ''; ?>" 
                        onclick="toggleLike(<?php echo $shortId; ?>, 'short')">
                    <i class="fas fa-thumbs-up"></i>
                    <span><?php echo formatViews($currentShort['likes_count']); ?></span>
                </button>
                <button class="short-action" onclick="toggleWatchLater(<?php echo $shortId; ?>, 'short')">
                    <i class="fas fa-thumbs-down"></i>
                    <span>Dislike</span>
                </button>
                <button class="short-action">
                    <i class="fas fa-comment"></i>
                    <span><?php echo $currentShort['comments_count']; ?></span>
                </button>
                <button class="short-action">
                    <i class="fas fa-share"></i>
                    <span>Paylaş</span>
                </button>
                <button class="short-action">
                    <i class="fas fa-ellipsis-h"></i>
                </button>
            </div>
            
            <div class="shorts-info">
                <div class="shorts-channel">
                    <img src="<?php echo SITE_URL; ?>/assets/uploads/avatars/<?php echo $currentShort['avatar']; ?>" 
                         alt="<?php echo sanitize($currentShort['channel_name'] ?: $currentShort['username']); ?>">
                    <span><?php echo sanitize($currentShort['channel_name'] ?: $currentShort['username']); ?></span>
                    <?php if (isLoggedIn() && $_SESSION['user_id'] != $currentShort['channel_id']): ?>
                        <button class="subscribe-btn <?php echo $isSubscribed ? 'subscribed' : ''; ?>" 
                                style="margin-left: 12px; padding: 6px 12px; font-size: 12px;"
                                onclick="toggleSubscribe(<?php echo $currentShort['channel_id']; ?>)">
                            <?php echo $isSubscribed ? 'Abone' : 'Abone ol'; ?>
                        </button>
                    <?php endif; ?>
                </div>
                <p class="shorts-title"><?php echo sanitize($currentShort['title']); ?></p>
                <p style="font-size: 12px; color: #aaa; margin-top: 4px;">
                    <?php echo formatViews($currentShort['views_count']); ?> görüntüleme
                </p>
            </div>
        </div>
    </div>
    
    <?php include __DIR__ . '/../includes/footer.php'; ?>
    
<?php } else {
    // Shorts listesi sayfası
    $stmt = $pdo->query("SELECT s.*, u.username, u.avatar, u.channel_name 
                         FROM shorts s 
                         JOIN users u ON s.user_id = u.id 
                         WHERE s.is_public = 1 
                         ORDER BY s.created_at DESC");
    $allShorts = $stmt->fetchAll();
    
    $currentPage = 'shorts';
    $pageTitle = 'Shorts';
    include __DIR__ . '/../includes/header.php';
    include __DIR__ . '/../includes/sidebar.php';
    ?>
    
    <div class="content">
        <div class="shorts-section">
            <div class="shorts-header">
                <i class="fas fa-bolt"></i>
                <h2>Shorts</h2>
            </div>
            <div class="shorts-grid">
                <?php foreach ($allShorts as $short): ?>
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
    
    <?php include __DIR__ . '/../includes/footer.php'; 
} ?>