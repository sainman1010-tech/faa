<?php
require_once __DIR__ . '/../includes/config.php';

// Giriş kontrolü
if (!isLoggedIn()) {
    header("Location: " . SITE_URL . "/pages/login.php");
    exit;
}

$error = '';
$success = '';

// Klasör izinlerini kontrol et
$folderErrors = [];
$folders = [
    'Video' => VIDEO_PATH,
    'Thumbnail' => THUMBNAIL_PATH
];
foreach ($folders as $name => $path) {
    if (!file_exists($path)) {
        $folderErrors[] = "$name klasörü mevcut değil: $path";
    } elseif (!is_writable($path)) {
        $folderErrors[] = "$name klasörü yazılabilir değil: $path";
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = isset($_POST['title']) ? trim($_POST['title']) : '';
    $description = isset($_POST['description']) ? trim($_POST['description']) : '';
    $category = isset($_POST['category']) ? $_POST['category'] : 'Genel';
    
    if (empty($title)) {
        $error = 'Video başlığı gerekli';
    } elseif (!isset($_FILES['video']) || $_FILES['video']['error'] != 0) {
        $error = 'Video dosyası yüklenemedi. Hata kodu: ' . $_FILES['video']['error'];
    } else {
        // Video yükle
        $videoResult = uploadFile($_FILES['video'], VIDEO_PATH, ['video/mp4', 'video/webm', 'video/avi', 'video/quicktime', 'video/x-msvideo', 'video/x-matroska'], MAX_VIDEO_SIZE);
        
        if (!$videoResult['success']) {
            $error = $videoResult['message'];
        } else {
            $videoPath = $videoResult['filename'];
            
            // Thumbnail yükle (varsa)
            $thumbnailPath = 'default-thumbnail.jpg';
            if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] == 0) {
                $thumbResult = uploadFile($_FILES['thumbnail'], THUMBNAIL_PATH, ['image/jpeg', 'image/png', 'image/webp', 'image/gif'], MAX_IMAGE_SIZE);
                if ($thumbResult['success']) {
                    $thumbnailPath = $thumbResult['filename'];
                }
            }
            
            // Video süresini al (basit bir yaklaşım)
            $duration = 0;
            
            // Veritabanına kaydet
            $stmt = $pdo->prepare("INSERT INTO videos (user_id, title, description, video_path, thumbnail_path, duration, category) 
                                   VALUES (?, ?, ?, ?, ?, ?, ?)");
            
            if ($stmt->execute([$_SESSION['user_id'], $title, $description, $videoPath, $thumbnailPath, $duration, $category])) {
                $success = 'Video başarıyla yüklendi!';
            } else {
                $error = 'Video kaydedilirken bir hata oluştu';
            }
        }
    }
}

$pageTitle = 'Video Yükle';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>

<div class="content">
    <div class="upload-container">
        <h2 style="margin-bottom: 24px;">Video Yükle</h2>
        
        <?php if (!empty($folderErrors)): ?>
            <div class="error-message" style="margin-bottom: 24px;">
                <strong>Klasör Hataları:</strong><br>
                <?php foreach ($folderErrors as $err): ?>
                    • <?php echo $err; ?><br>
                <?php endforeach; ?>
                <br><strong>Çözüm:</strong> <code>assets/uploads/</code> klasörüne ve alt klasörlere yazma izni verin.
            </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="error-message" style="margin-bottom: 24px;"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="success-message" style="margin-bottom: 24px;">
                <?php echo $success; ?>
                <br><a href="<?php echo SITE_URL; ?>/pages/my-videos.php" style="color: #3ea6ff;">Videolarımı görüntüle</a>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="" enctype="multipart/form-data" class="upload-form">
            <div class="form-group">
                <label class="form-label">Video Dosyası</label>
                <input type="file" name="video" class="form-input" accept="video/*" required>
                <small style="color: var(--text-secondary);">Maksimum dosya boyutu: 500MB</small>
            </div>
            
            <div class="form-group">
                <label class="form-label">Kapak Resmi (İsteğe bağlı)</label>
                <input type="file" name="thumbnail" class="form-input" accept="image/*">
            </div>
            
            <div class="form-group">
                <label class="form-label">Başlık</label>
                <input type="text" name="title" class="form-input" placeholder="Video başlığı" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">Açıklama</label>
                <textarea name="description" class="form-input" rows="4" placeholder="Video açıklaması"></textarea>
            </div>
            
            <div class="form-group">
                <label class="form-label">Kategori</label>
                <select name="category" class="form-input">
                    <option value="Genel">Genel</option>
                    <option value="Müzik">Müzik</option>
                    <option value="Oyun">Oyun</option>
                    <option value="Eğitim">Eğitim</option>
                    <option value="Eğlence">Eğlence</option>
                    <option value="Haber">Haber</option>
                    <option value="Spor">Spor</option>
                    <option value="Teknoloji">Teknoloji</option>
                    <option value="Film">Film</option>
                </select>
            </div>
            
            <button type="submit" class="auth-btn">Video Yükle</button>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>