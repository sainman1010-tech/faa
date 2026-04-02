<?php
$currentPage = isset($currentPage) ? $currentPage : 'home';
?>
<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-section">
        <a href="<?php echo SITE_URL; ?>/index.php" class="sidebar-item <?php echo $currentPage == 'home' ? 'active' : ''; ?>">
            <i class="fas fa-home"></i>
            <span>Ana sayfa</span>
        </a>
        <a href="<?php echo SITE_URL; ?>/pages/shorts.php" class="sidebar-item <?php echo $currentPage == 'shorts' ? 'active' : ''; ?>">
            <i class="fas fa-bolt"></i>
            <span>Shorts</span>
        </a>
        <a href="<?php echo SITE_URL; ?>/pages/subscriptions.php" class="sidebar-item <?php echo $currentPage == 'subscriptions' ? 'active' : ''; ?>">
            <i class="fas fa-users"></i>
            <span>Abonelikler</span>
        </a>
    </div>
    
    <?php if (isLoggedIn()): ?>
    <div class="sidebar-section">
        <div class="sidebar-title">Siz</div>
        <a href="<?php echo SITE_URL; ?>/pages/channel.php?id=<?php echo $_SESSION['user_id']; ?>" class="sidebar-item <?php echo $currentPage == 'channel' ? 'active' : ''; ?>">
            <i class="fas fa-user-circle"></i>
            <span>Kanalım</span>
        </a>
        <a href="<?php echo SITE_URL; ?>/pages/history.php" class="sidebar-item <?php echo $currentPage == 'history' ? 'active' : ''; ?>">
            <i class="fas fa-history"></i>
            <span>Geçmiş</span>
        </a>
        <a href="<?php echo SITE_URL; ?>/pages/playlists.php" class="sidebar-item <?php echo $currentPage == 'playlists' ? 'active' : ''; ?>">
            <i class="fas fa-play-circle"></i>
            <span>Oynatma listeleri</span>
        </a>
        <a href="<?php echo SITE_URL; ?>/pages/my-videos.php" class="sidebar-item <?php echo $currentPage == 'my-videos' ? 'active' : ''; ?>">
            <i class="fas fa-video"></i>
            <span>Videolarım</span>
        </a>
        <a href="<?php echo SITE_URL; ?>/pages/watch-later.php" class="sidebar-item <?php echo $currentPage == 'watch-later' ? 'active' : ''; ?>">
            <i class="fas fa-clock"></i>
            <span>Daha sonra izle</span>
        </a>
        <a href="<?php echo SITE_URL; ?>/pages/liked-videos.php" class="sidebar-item <?php echo $currentPage == 'liked' ? 'active' : ''; ?>">
            <i class="fas fa-thumbs-up"></i>
            <span>Beğendiğim videolar</span>
        </a>
    </div>
    <?php endif; ?>
    
    <div class="sidebar-section">
        <div class="sidebar-title">Keşfet</div>
        <a href="<?php echo SITE_URL; ?>/pages/trending.php" class="sidebar-item <?php echo $currentPage == 'trending' ? 'active' : ''; ?>">
            <i class="fas fa-fire"></i>
            <span>Trendler</span>
        </a>
        <a href="<?php echo SITE_URL; ?>/pages/music.php" class="sidebar-item <?php echo $currentPage == 'music' ? 'active' : ''; ?>">
            <i class="fas fa-music"></i>
            <span>Müzik</span>
        </a>
        <a href="<?php echo SITE_URL; ?>/pages/movies.php" class="sidebar-item <?php echo $currentPage == 'movies' ? 'active' : ''; ?>">
            <i class="fas fa-film"></i>
            <span>Filmler</span>
        </a>
        <a href="<?php echo SITE_URL; ?>/pages/live.php" class="sidebar-item <?php echo $currentPage == 'live' ? 'active' : ''; ?>">
            <i class="fas fa-broadcast-tower"></i>
            <span>Canlı</span>
        </a>
        <a href="<?php echo SITE_URL; ?>/pages/gaming.php" class="sidebar-item <?php echo $currentPage == 'gaming' ? 'active' : ''; ?>">
            <i class="fas fa-gamepad"></i>
            <span>Oyun</span>
        </a>
        <a href="<?php echo SITE_URL; ?>/pages/podcasts.php" class="sidebar-item <?php echo $currentPage == 'podcasts' ? 'active' : ''; ?>">
            <i class="fas fa-podcast"></i>
            <span>Podcast'ler</span>
        </a>
    </div>
    
    <?php if (isLoggedIn()): ?>
    <div class="sidebar-section">
        <div class="sidebar-title">Abonelikler</div>
        <?php
        // Kullanıcının aboneliklerini getir
        $stmt = $pdo->prepare("SELECT u.id, u.username, u.avatar, u.channel_name 
                               FROM subscriptions s 
                               JOIN users u ON s.channel_id = u.id 
                               WHERE s.subscriber_id = ? 
                               LIMIT 5");
        $stmt->execute([$_SESSION['user_id']]);
        $subscriptions = $stmt->fetchAll();
        
        if (count($subscriptions) > 0):
            foreach ($subscriptions as $sub):
        ?>
        <a href="<?php echo SITE_URL; ?>/pages/channel.php?id=<?php echo $sub['id']; ?>" class="sidebar-item">
            <img src="<?php echo SITE_URL; ?>/assets/uploads/avatars/<?php echo $sub['avatar']; ?>" 
                 alt="<?php echo sanitize($sub['channel_name'] ?: $sub['username']); ?>" 
                 style="width: 24px; height: 24px; border-radius: 50%;">
            <span><?php echo sanitize($sub['channel_name'] ?: $sub['username']); ?></span>
        </a>
        <?php 
            endforeach;
        else:
        ?>
        <div class="sidebar-subtitle">Henüz abone değilsiniz</div>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</aside>

<script>
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const content = document.querySelector('.content');
    
    if (sidebar.style.display === 'none') {
        sidebar.style.display = 'block';
        if (content) content.style.marginLeft = '240px';
    } else {
        sidebar.style.display = 'none';
        if (content) content.style.marginLeft = '0';
    }
}
</script>