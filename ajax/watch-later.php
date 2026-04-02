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
    // Mevcut kaydı kontrol et
    if ($type == 'video') {
        $stmt = $pdo->prepare("SELECT id FROM watch_later WHERE user_id = ? AND video_id = ?");
        $stmt->execute([$userId, $id]);
    } else {
        $stmt = $pdo->prepare("SELECT id FROM watch_later WHERE user_id = ? AND short_id = ?");
        $stmt->execute([$userId, $id]);
    }
    
    $existing = $stmt->fetch();
    
    if ($existing) {
        // Kaldır
        if ($type == 'video') {
            $pdo->prepare("DELETE FROM watch_later WHERE user_id = ? AND video_id = ?")->execute([$userId, $id]);
        } else {
            $pdo->prepare("DELETE FROM watch_later WHERE user_id = ? AND short_id = ?")->execute([$userId, $id]);
        }
        
        echo json_encode(['success' => true, 'message' => 'Daha sonra izle listesinden kaldırıldı', 'added' => false]);
    } else {
        // Ekle
        if ($type == 'video') {
            $pdo->prepare("INSERT INTO watch_later (user_id, video_id) VALUES (?, ?)")->execute([$userId, $id]);
        } else {
            $pdo->prepare("INSERT INTO watch_later (user_id, short_id) VALUES (?, ?)")->execute([$userId, $id]);
        }
        
        echo json_encode(['success' => true, 'message' => 'Daha sonra izle listesine eklendi', 'added' => true]);
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Veritabanı hatası']);
}
?>