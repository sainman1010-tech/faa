<?php
require_once __DIR__ . '/../includes/config.php';

$videoId = isset($_GET['v']) ? intval($_GET['v']) : 0;

if (!$videoId) {
    header("Location: " . SITE_URL . "/index.php");
    exit;
}

// Video bilgilerini getir
$stmt = $pdo->prepare("SELECT v.*, u.username, u.avatar, u.channel_name, u.id as channel_id, u.subscribers_count 
                       FROM videos v 
                       JOIN users u ON v.user_id = u.id 
                       WHERE v.id = ? AND v.is_public = 1");
$stmt->execute([$videoId]);
$video = $stmt->fetch();

if (!$video) {
    header("Location: " . SITE_URL . "/index.php");
    exit;
}

// Yorumları getir
$stmt = $pdo->prepare("SELECT c.*, u.username, u.avatar 
                       FROM comments c 
                       JOIN users u ON c.user_id = u.id 
                       WHERE c.video_id = ? AND c.parent_id IS NULL 
                       ORDER BY c.created_at DESC");
$stmt->execute([$videoId]);
$comments = $stmt->fetchAll();

// İlgili videoları getir
$stmt = $pdo->prepare("SELECT v.*, u.username, u.avatar, u.channel_name 
                       FROM videos v 
                       JOIN users u ON v.user_id = u.id 
                       WHERE v.id != ? AND v.is_public = 1 
                       ORDER BY RAND() 
                       LIMIT 10");
$stmt->execute([$videoId]);
$relatedVideos = $stmt->fetchAll();

// Beğeni durumunu kontrol et
$likeStatus = isLoggedIn() ? getLikeStatus($_SESSION['user_id'], $videoId, null) : null;
$isSubscribed = isLoggedIn() ? isSubscribed($_SESSION['user_id'], $video['channel_id']) : false;

$pageTitle = $video['title'];
include __DIR__ . '/../includes/header.php';
?>

<div class="content" style="margin-left: 0; padding: 24px;">
    <div class="video-player-container">
        <div class="main-content">
            <!-- Video Player -->
            <div class="main-video">
                <video controls autoplay onplay="recordView(<?php echo $videoId; ?>, 'video')">
                    <source src="<?php echo SITE_URL; ?>/assets/uploads/videos/<?php echo $video['video_path']; ?>" type="video/mp4">
                    Tarayıcınız video oynatmayı desteklemiyor.
                </video>
            </div>
            
            <!-- Video Info -->
            <div class="video-player-info">
                <h1 class="video-player-title"><?php echo sanitize($video['title']); ?></h1>
                
                <div class="video-player-actions">
                    <div class="channel-info">
                        <img src="<?php echo SITE_URL; ?>/assets/uploads/avatars/<?php echo $video['avatar']; ?>" 
                             alt="<?php echo sanitize($video['channel_name'] ?: $video['username']); ?>" 
                             class="channel-avatar">
                        <div class="channel-details">
                            <h4><?php echo sanitize($video['channel_name'] ?: $video['username']); ?></h4>
                            <p><?php echo formatViews($video['subscribers_count']); ?> abone</p>
                        </div>
                        <?php if (isLoggedIn() && $_SESSION['user_id'] != $video['channel_id']): ?>
                            <button class="subscribe-btn <?php echo $isSubscribed ? 'subscribed' : ''; ?>" 
                                    onclick="toggleSubscribe(<?php echo $video['channel_id']; ?>)">
                                <?php echo $isSubscribed ? 'Abone olundu' : 'Abone ol'; ?>
                            </button>
                        <?php endif; ?>
                    </div>
                    
                    <div class="action-buttons">
                        <button class="action-btn <?php echo $likeStatus == 'like' ? 'active' : ''; ?>" 
                                onclick="toggleLike(<?php echo $videoId; ?>, 'video')">
                            <i class="fas fa-thumbs-up"></i>
                            <span><?php echo formatViews($video['likes_count']); ?></span>
                        </button>
                        <button class="action-btn" onclick="toggleWatchLater(<?php echo $videoId; ?>, 'video')">
                            <i class="fas fa-clock"></i>
                            <span>Daha sonra izle</span>
                        </button>
                        <button class="action-btn">
                            <i class="fas fa-share"></i>
                            <span>Paylaş</span>
                        </button>
                        <button class="action-btn">
                            <i class="fas fa-ellipsis-h"></i>
                        </button>
                    </div>
                </div>
                
                <!-- Description -->
                <div class="video-description">
                    <p><strong><?php echo formatViews($video['views_count']); ?> görüntüleme</strong> • <?php echo formatDate($video['created_at']); ?></p>
                    <p style="margin-top: 12px;"><?php echo nl2br(sanitize($video['description'])); ?></p>
                </div>
                
                <!-- Comments Section -->
                <div class="comments-section">
                    <h3 class="comments-header"><?php echo $video['comments_count']; ?> Yorum</h3>
                    
                    <?php if (isLoggedIn()): ?>
                    <form class="comment-form" onsubmit="submitComment(event, <?php echo $videoId; ?>, 'video')">
                        <img src="<?php echo SITE_URL; ?>/assets/uploads/avatars/<?php echo $currentUser['avatar']; ?>" 
                             alt="Profil" class="channel-avatar">
                        <input type="text" class="comment-input" placeholder="Yorum ekleyin...">
                        <button type="submit" class="comment-submit">Yorum Yap</button>
                    </form>
                    <?php endif; ?>
                    
                    <?php foreach ($comments as $comment): ?>
                    <div class="comment">
                        <img src="<?php echo SITE_URL; ?>/assets/uploads/avatars/<?php echo $comment['avatar']; ?>" 
                             alt="<?php echo sanitize($comment['username']); ?>" class="channel-avatar">
                        <div class="comment-content">
                            <h5><?php echo sanitize($comment['username']); ?> <span><?php echo formatDate($comment['created_at']); ?></span></h5>
                            <p><?php echo nl2br(sanitize($comment['content'])); ?></p>
                            <div class="comment-actions">
                                <button class="comment-action">
                                    <i class="fas fa-thumbs-up"></i>
                                    <span><?php echo $comment['likes_count']; ?></span>
                                </button>
                                <button class="comment-action">
                                    <i class="fas fa-thumbs-down"></i>
                                </button>
                                <button class="comment-action">Yanıtla</button>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        
        <!-- Related Videos -->
        <div class="related-videos">
            <h3 style="margin-bottom: 16px; font-size: 16px;">İlgili videolar</h3>
            <?php foreach ($relatedVideos as $related): ?>
            <div class="related-video" onclick="location.href='<?php echo SITE_URL; ?>/pages/watch.php?v=<?php echo $related['id']; ?>'">
                <div class="related-thumbnail">
                    <img src="<?php echo SITE_URL; ?>/assets/uploads/thumbnails/<?php echo $related['thumbnail_path']; ?>" 
                         alt="<?php echo sanitize($related['title']); ?>">
                </div>
                <div class="related-info">
                    <h4 class="related-title"><?php echo sanitize($related['title']); ?></h4>
                    <div class="related-meta">
                        <?php echo sanitize($related['channel_name'] ?: $related['username']); ?><br>
                        <?php echo formatViews($related['views_count']); ?> görüntüleme
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>