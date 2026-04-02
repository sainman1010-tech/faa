    </div>
    
    <script>
    // Global JavaScript fonksiyonları
    
    // Beğeni işlemi
    function toggleLike(videoId, type = 'video') {
        fetch('<?php echo SITE_URL; ?>/ajax/like.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `id=${videoId}&type=${type}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert(data.message || 'Bir hata oluştu');
            }
        })
        .catch(error => console.error('Error:', error));
    }
    
    // Abone olma işlemi
    function toggleSubscribe(channelId) {
        fetch('<?php echo SITE_URL; ?>/ajax/subscribe.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `channel_id=${channelId}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert(data.message || 'Bir hata oluştu');
            }
        })
        .catch(error => console.error('Error:', error));
    }
    
    // Daha sonra izle işlemi
    function toggleWatchLater(videoId, type = 'video') {
        fetch('<?php echo SITE_URL; ?>/ajax/watch-later.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `id=${videoId}&type=${type}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
            } else {
                alert(data.message || 'Bir hata oluştu');
            }
        })
        .catch(error => console.error('Error:', error));
    }
    
    // Yorum gönderme
    function submitComment(event, videoId, type = 'video') {
        event.preventDefault();
        const input = event.target.querySelector('.comment-input');
        const content = input.value.trim();
        
        if (!content) return;
        
        fetch('<?php echo SITE_URL; ?>/ajax/comment.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `id=${videoId}&type=${type}&content=${encodeURIComponent(content)}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert(data.message || 'Bir hata oluştu');
            }
        })
        .catch(error => console.error('Error:', error));
    }
    
    // Video görüntülenme kaydetme
    function recordView(videoId, type = 'video') {
        fetch('<?php echo SITE_URL; ?>/ajax/view.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `id=${videoId}&type=${type}`
        })
        .catch(error => console.error('Error:', error));
    }
    
    // Arama önerileri
    const searchInput = document.querySelector('.search-input');
    if (searchInput) {
        let debounceTimer;
        searchInput.addEventListener('input', function() {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(() => {
                // Arama önerileri burada gösterilebilir
            }, 300);
        });
    }
    </script>
</body>
</html>