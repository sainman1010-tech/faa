<?php
require_once __DIR__ . '/../includes/config.php';

header('Content-Type: application/json');

$id = isset($_POST['id']) ? intval($_POST['id']) : 0;
$type = isset($_POST['type']) ? $_POST['type'] : 'video';

if (!$id) {
    echo json_encode(['success' => false, 'message' => 'Geçersiz ID']);
    exit;
}

try {
    // Görüntülenme sayısını artır
    if ($type == 'video') {
        $pdo->prepare("UPDATE videos SET views_count = views_count + 1 WHERE id = ?")->execute([$id]);
    } else {
        $pdo->prepare("UPDATE shorts SET views_count = views_count + 1 WHERE id = ?")->execute([$id]);
    }
    
    // Giriş yapmış kullanıcı için izleme geçmişine ekle
    if (isLoggedIn()) {
        $userId = $_SESSION['user_id'];
        
        // Mevcut kaydı kontrol et
        if ($type == 'video') {
            $stmt = $pdo->prepare("SELECT id FROM watch_history WHERE user_id = ? AND video_id = ?");
            $stmt->execute([$userId, $id]);
        } else {
            $stmt = $pdo->prepare("SELECT id FROM watch_history WHERE user_id = ? AND short_id = ?");
            $stmt->execute([$userId, $id]);
        }
        
        $existing = $stmt->fetch();
        
        if ($existing) {
            // Güncelle
            if ($type == 'video') {
                $pdo->prepare("UPDATE watch_history SET watched_at = NOW() WHERE user_id = ? AND video_id = ?")
                    ->execute([$userId, $id]);
            } else {
                $pdo->prepare("UPDATE watch_history SET watched_at = NOW() WHERE user_id = ? AND short_id = ?")
                    ->execute([$userId, $id]);
            }
        } else {
            // Yeni kayıt ekle
            if ($type == 'video') {
                $pdo->prepare("INSERT INTO watch_history (user_id, video_id) VALUES (?, ?)")
                    ->execute([$userId, $id]);
            } else {
                $pdo->prepare("INSERT INTO watch_history (user_id, short_id) VALUES (?, ?)")
                    ->execute([$userId, $id]);
            }
        }
    }
    
    echo json_encode(['success' => true, 'message' => 'Görüntülenme kaydedildi']);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Veritabanı hatası']);
}
?>