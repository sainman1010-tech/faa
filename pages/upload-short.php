<?php
require_once __DIR__ . '/../includes/config.php';

// Giriş kontrolü
if (!isLoggedIn()) {
    header("Location: " . SITE_URL . "/pages/login.php");
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = isset($_POST['title']) ? trim($_POST['title']) : '';
    $description = isset($_POST['description']) ? trim($_POST['description']) : '';
    
    if (empty($title)) {
        $error = 'Short başlığı gerekli';
    } elseif (!isset($_FILES['video']) || $_FILES['video']['error'] != 0) {
        $error = 'Video dosyası yüklenemedi';
    } else {
        // Video yükle
        $videoResult = uploadFile($_FILES['video'], SHORTS_PATH, ['video/mp4', 'video/webm', 'video/avi'], MAX_VIDEO_SIZE);
        
        if (!$videoResult['success']) {
            $error = $videoResult['message'];
        } else {
            $videoPath = $videoResult['filename'];
            
            // Thumbnail yükle (varsa)
            $thumbnailPath = 'default-short-thumbnail.jpg';
            if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] == 0) {
                $thumbResult = uploadFile($_FILES['thumbnail'], THUMBNAIL_PATH, ['image/jpeg', 'image/png', 'image/webp'], MAX_IMAGE_SIZE);
                if ($thumbResult['success']) {
                    $thumbnailPath = $thumbResult['filename'];
                }
            }
            
            // Veritabanına kaydet
            $stmt = $pdo->prepare("INSERT INTO shorts (user_id, title, description, video_path, thumbnail_path) 
                                   VALUES (?, ?, ?, ?, ?)");
            
            if ($stmt->execute([$_SESSION['user_id'], $title, $description, $videoPath, $thumbnailPath])) {
                $success = 'Short başarıyla yüklendi!';
            } else {
                $error = 'Short kaydedilirken bir hata oluştu';
            }
        }
    }
}

$pageTitle = 'Short Yükle';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>

<div class="content">
    <div class="upload-container">
        <h2 style="margin-bottom: 24px;">Short Yükle</h2>
        
        <?php if ($error): ?>
            <div class="error-message" style="margin-bottom: 24px;"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="success-message" style="margin-bottom: 24px;">
                <?php echo $success; ?>
                <br><a href="<?php echo SITE_URL; ?>/pages/shorts.php" style="color: #3ea6ff;">Shorts'ları görüntüle</a>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="" enctype="multipart/form-data" class="upload-form">
            <div class="form-group">
                <label class="form-label">Short Video Dosyası (Dikey format önerilir)</label>
                <input type="file" name="video" class="form-input" accept="video/*" required>
                <small style="color: var(--text-secondary);">Maksimum dosya boyutu: 100MB</small>
            </div>
            
            <div class="form-group">
                <label class="form-label">Kapak Resmi (İsteğe bağlı)</label>
                <input type="file" name="thumbnail" class="form-input" accept="image/*">
            </div>
            
            <div class="form-group">
                <label class="form-label">Başlık</label>
                <input type="text" name="title" class="form-input" placeholder="Short başlığı" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">Açıklama</label>
                <textarea name="description" class="form-input" rows="4" placeholder="Short açıklaması"></textarea>
            </div>
            
            <button type="submit" class="auth-btn">Short Yükle</button>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>