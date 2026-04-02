<?php
// Veritabanı yapılandırması
// XAMPP için varsayılan ayarlar

define('DB_HOST', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', ''); // XAMPP varsayılan şifre boş
define('DB_NAME', 'youtube_clone');

// Site yapılandırması
define('SITE_URL', 'http://localhost/youtube-clone-php');
define('SITE_NAME', 'YouTube Clone');

// Dosya yükleme ayarları - ABSOLUTE PATH
define('BASE_PATH', dirname(__DIR__) . '/');
define('UPLOAD_PATH', BASE_PATH . 'assets/uploads/');
define('VIDEO_PATH', UPLOAD_PATH . 'videos/');
define('THUMBNAIL_PATH', UPLOAD_PATH . 'thumbnails/');
define('SHORTS_PATH', UPLOAD_PATH . 'shorts/');
define('AVATAR_PATH', UPLOAD_PATH . 'avatars/');

// Upload klasörlerini oluştur (yoksa)
$uploadDirs = [UPLOAD_PATH, VIDEO_PATH, THUMBNAIL_PATH, SHORTS_PATH, AVATAR_PATH];
foreach ($uploadDirs as $dir) {
    if (!file_exists($dir)) {
        @mkdir($dir, 0777, true);
    }
}

// Maksimum dosya boyutları (byte)
define('MAX_VIDEO_SIZE', 500 * 1024 * 1024); // 500MB
define('MAX_IMAGE_SIZE', 5 * 1024 * 1024); // 5MB

// Oturum başlat
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Hata raporlama
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USERNAME,
        DB_PASSWORD,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    die("Veritabanı bağlantı hatası: " . $e->getMessage());
}

// Oturum kontrolü fonksiyonu
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Giriş yapmış kullanıcı bilgisi
function getCurrentUser() {
    global $pdo;
    if (!isLoggedIn()) return null;
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch();
}

// Güvenli çıkış
function logout() {
    session_destroy();
    header("Location: " . SITE_URL . "/pages/login.php");
    exit;
}

// Güvenlik fonksiyonları
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

function generateSlug($string) {
    $string = strtolower($string);
    $string = preg_replace('/[^a-z0-9-]/', '-', $string);
    $string = preg_replace('/-+/', '-', $string);
    return trim($string, '-');
}

// Dosya yükleme fonksiyonu
function uploadFile($file, $destination, $allowedTypes = [], $maxSize = 0) {
    // Hata kontrolü
    if (!isset($file['tmp_name']) || empty($file['tmp_name'])) {
        return ['success' => false, 'message' => 'Dosya yüklenemedi. Lütfen bir dosya seçin.'];
    }
    
    // PHP upload hatası kontrolü
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errorMessages = [
            UPLOAD_ERR_INI_SIZE => 'Dosya boyutu sunucu limitini aşıyor (php.ini)',
            UPLOAD_ERR_FORM_SIZE => 'Dosya boyutu form limitini aşıyor',
            UPLOAD_ERR_PARTIAL => 'Dosya kısmen yüklendi',
            UPLOAD_ERR_NO_FILE => 'Dosya yüklenmedi',
            UPLOAD_ERR_NO_TMP_DIR => 'Geçici klasör bulunamadı',
            UPLOAD_ERR_CANT_WRITE => 'Diske yazma hatası',
            UPLOAD_ERR_EXTENSION => 'PHP uzantısı dosya yüklemeyi durdurdu'
        ];
        return ['success' => false, 'message' => $errorMessages[$file['error']] ?? 'Bilinmeyen yükleme hatası'];
    }
    
    // Boyut kontrolü
    if ($maxSize > 0 && $file['size'] > $maxSize) {
        $maxMB = round($maxSize / 1024 / 1024, 2);
        return ['success' => false, 'message' => "Dosya boyutu çok büyük. Maksimum: {$maxMB}MB"];
    }
    
    // Dosya türü kontrolü
    if (!empty($allowedTypes) && !in_array($file['type'], $allowedTypes)) {
        return ['success' => false, 'message' => 'Geçersiz dosya türü. İzin verilenler: ' . implode(', ', $allowedTypes)];
    }
    
    // Hedef klasörün varlığını kontrol et
    if (!file_exists($destination)) {
        if (!@mkdir($destination, 0777, true)) {
            return ['success' => false, 'message' => 'Hedef klasör oluşturulamadı: ' . $destination];
        }
    }
    
    // Klasör yazılabilir mi kontrol et
    if (!is_writable($destination)) {
        @chmod($destination, 0777);
        if (!is_writable($destination)) {
            return ['success' => false, 'message' => 'Klasör yazma izni yok: ' . $destination];
        }
    }
    
    // Dosya adını temizle (Türkçe karakterleri ve boşlukları düzelt)
    $originalName = basename($file['name']);
    $extension = pathinfo($originalName, PATHINFO_EXTENSION);
    $safeName = uniqid() . '.' . strtolower($extension);
    
    $filepath = $destination . $safeName;
    
    // Dosyayı taşı
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return ['success' => true, 'filename' => $safeName, 'path' => $filepath];
    }
    
    return ['success' => false, 'message' => 'Dosya kaydedilemedi. Hedef: ' . $filepath];
}

// Video süresi formatı
function formatDuration($seconds) {
    $hours = floor($seconds / 3600);
    $minutes = floor(($seconds % 3600) / 60);
    $secs = $seconds % 60;
    
    if ($hours > 0) {
        return sprintf("%d:%02d:%02d", $hours, $minutes, $secs);
    }
    return sprintf("%d:%02d", $minutes, $secs);
}

// Görüntülenme sayısı formatı
function formatViews($views) {
    if ($views >= 1000000) {
        return round($views / 1000000, 1) . 'M';
    } elseif ($views >= 1000) {
        return round($views / 1000, 1) . 'B';
    }
    return $views;
}

// Tarih formatı
function formatDate($date) {
    $timestamp = strtotime($date);
    $now = time();
    $diff = $now - $timestamp;
    
    if ($diff < 60) {
        return 'Az önce';
    } elseif ($diff < 3600) {
        return floor($diff / 60) . ' dakika önce';
    } elseif ($diff < 86400) {
        return floor($diff / 3600) . ' saat önce';
    } elseif ($diff < 604800) {
        return floor($diff / 86400) . ' gün önce';
    } elseif ($diff < 2592000) {
        return floor($diff / 604800) . ' hafta önce';
    } elseif ($diff < 31536000) {
        return floor($diff / 2592000) . ' ay önce';
    }
    return floor($diff / 31536000) . ' yıl önce';
}

// Abone olma kontrolü
function isSubscribed($subscriberId, $channelId) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT id FROM subscriptions WHERE subscriber_id = ? AND channel_id = ?");
    $stmt->execute([$subscriberId, $channelId]);
    return $stmt->fetch() !== false;
}

// Beğeni kontrolü
function getLikeStatus($userId, $videoId = null, $shortId = null) {
    global $pdo;
    if ($videoId) {
        $stmt = $pdo->prepare("SELECT type FROM likes WHERE user_id = ? AND video_id = ?");
        $stmt->execute([$userId, $videoId]);
    } else {
        $stmt = $pdo->prepare("SELECT type FROM likes WHERE user_id = ? AND short_id = ?");
        $stmt->execute([$userId, $shortId]);
    }
    $result = $stmt->fetch();
    return $result ? $result['type'] : null;
}

// Daha sonra izle kontrolü
function isInWatchLater($userId, $videoId = null, $shortId = null) {
    global $pdo;
    if ($videoId) {
        $stmt = $pdo->prepare("SELECT id FROM watch_later WHERE user_id = ? AND video_id = ?");
        $stmt->execute([$userId, $videoId]);
    } else {
        $stmt = $pdo->prepare("SELECT id FROM watch_later WHERE user_id = ? AND short_id = ?");
        $stmt->execute([$userId, $shortId]);
    }
    return $stmt->fetch() !== false;
}
?>