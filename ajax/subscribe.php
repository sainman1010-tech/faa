<?php
require_once __DIR__ . '/../includes/config.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Giriş yapmalısınız']);
    exit;
}

$userId = $_SESSION['user_id'];
$channelId = isset($_POST['channel_id']) ? intval($_POST['channel_id']) : 0;

if (!$channelId) {
    echo json_encode(['success' => false, 'message' => 'Geçersiz kanal ID']);
    exit;
}

if ($userId == $channelId) {
    echo json_encode(['success' => false, 'message' => 'Kendinize abone olamazsınız']);
    exit;
}

try {
    // Mevcut aboneliği kontrol et
    $stmt = $pdo->prepare("SELECT id FROM subscriptions WHERE subscriber_id = ? AND channel_id = ?");
    $stmt->execute([$userId, $channelId]);
    $existingSub = $stmt->fetch();
    
    if ($existingSub) {
        // Aboneliği kaldır
        $stmt = $pdo->prepare("DELETE FROM subscriptions WHERE id = ?");
        $stmt->execute([$existingSub['id']]);
        
        // Abone sayısını güncelle
        $pdo->prepare("UPDATE users SET subscribers_count = subscribers_count - 1 WHERE id = ?")->execute([$channelId]);
        
        echo json_encode(['success' => true, 'message' => 'Abonelikten çıkıldı', 'subscribed' => false]);
    } else {
        // Yeni abonelik ekle
        $stmt = $pdo->prepare("INSERT INTO subscriptions (subscriber_id, channel_id) VALUES (?, ?)");
        $stmt->execute([$userId, $channelId]);
        
        // Abone sayısını güncelle
        $pdo->prepare("UPDATE users SET subscribers_count = subscribers_count + 1 WHERE id = ?")->execute([$channelId]);
        
        // Bildirim oluştur
        $pdo->prepare("INSERT INTO notifications (user_id, type, message, related_id) VALUES (?, 'subscribe', 'Yeni bir abone kazandınız!', ?)")->execute([$channelId, $userId]);
        
        echo json_encode(['success' => true, 'message' => 'Abone olundu', 'subscribed' => true]);
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Veritabanı hatası']);
}
?>