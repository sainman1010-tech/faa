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
$content = isset($_POST['content']) ? trim($_POST['content']) : '';
$parentId = isset($_POST['parent_id']) ? intval($_POST['parent_id']) : null;

if (!$id || empty($content)) {
    echo json_encode(['success' => false, 'message' => 'Geçersiz veri']);
    exit;
}

try {
    if ($type == 'video') {
        $stmt = $pdo->prepare("INSERT INTO comments (user_id, video_id, parent_id, content) VALUES (?, ?, ?, ?)");
        $stmt->execute([$userId, $id, $parentId, $content]);
        
        // Yorum sayısını güncelle
        $pdo->prepare("UPDATE videos SET comments_count = comments_count + 1 WHERE id = ?")->execute([$id]);
        
        // Video sahibine bildirim gönder
        $videoStmt = $pdo->prepare("SELECT user_id, title FROM videos WHERE id = ?");
        $videoStmt->execute([$id]);
        $video = $videoStmt->fetch();
        
        if ($video && $video['user_id'] != $userId) {
            $pdo->prepare("INSERT INTO notifications (user_id, type, message, related_id) VALUES (?, 'comment', ?, ?)")
                ->execute([$video['user_id'], 'Videonuza yeni bir yorum yapıldı: ' . substr($content, 0, 50), $id]);
        }
    } else {
        $stmt = $pdo->prepare("INSERT INTO comments (user_id, short_id, parent_id, content) VALUES (?, ?, ?, ?)");
        $stmt->execute([$userId, $id, $parentId, $content]);
        
        // Yorum sayısını güncelle
        $pdo->prepare("UPDATE shorts SET comments_count = comments_count + 1 WHERE id = ?")->execute([$id]);
    }
    
    echo json_encode(['success' => true, 'message' => 'Yorum eklendi']);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Veritabanı hatası']);
}
?>