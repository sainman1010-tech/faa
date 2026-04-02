<?php
require_once __DIR__ . '/../includes/config.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Giriş yapmalısınız']);
    exit;
}

$userId = $_SESSION['user_id'];
$id = isset($_POST['id']) ? intval($_POST['id']) : 0;
$type = isset($_POST['type']) ? $_POST['type'] : 'video';

if (!$id) {
    echo json_encode(['success' => false, 'message' => 'Geçersiz ID']);
    exit;
}

try {
    // Mevcut beğeniyi kontrol et
    if ($type == 'video') {
        $stmt = $pdo->prepare("SELECT id, type FROM likes WHERE user_id = ? AND video_id = ? AND short_id IS NULL");
        $stmt->execute([$userId, $id]);
    } else {
        $stmt = $pdo->prepare("SELECT id, type FROM likes WHERE user_id = ? AND short_id = ? AND video_id IS NULL");
        $stmt->execute([$userId, $id]);
    }
    
    $existingLike = $stmt->fetch();
    
    if ($existingLike) {
        // Beğeniyi kaldır (toggle)
        $stmt = $pdo->prepare("DELETE FROM likes WHERE id = ?");
        $stmt->execute([$existingLike['id']]);
        
        // Sayaçları güncelle
        if ($type == 'video') {
            $pdo->prepare("UPDATE videos SET likes_count = likes_count - 1 WHERE id = ?")->execute([$id]);
        } else {
            $pdo->prepare("UPDATE shorts SET likes_count = likes_count - 1 WHERE id = ?")->execute([$id]);
        }
        
        echo json_encode(['success' => true, 'message' => 'Beğeni kaldırıldı', 'liked' => false]);
    } else {
        // Yeni beğeni ekle
        if ($type == 'video') {
            $stmt = $pdo->prepare("INSERT INTO likes (user_id, video_id, type) VALUES (?, ?, 'like')");
            $stmt->execute([$userId, $id]);
            $pdo->prepare("UPDATE videos SET likes_count = likes_count + 1 WHERE id = ?")->execute([$id]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO likes (user_id, short_id, type) VALUES (?, ?, 'like')");
            $stmt->execute([$userId, $id]);
            $pdo->prepare("UPDATE shorts SET likes_count = likes_count + 1 WHERE id = ?")->execute([$id]);
        }
        
        echo json_encode(['success' => true, 'message' => 'Beğenildi', 'liked' => true]);
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Veritabanı hatası']);
}
?>