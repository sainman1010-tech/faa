<?php
require_once __DIR__ . '/../includes/config.php';

$currentPage = 'live';
$pageTitle = 'Canlı';

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>

<div class="content">
    <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 24px;">
        <i class="fas fa-broadcast-tower" style="font-size: 32px; color: #ff0000;"></i>
        <h2>Canlı</h2>
    </div>
    
    <div class="empty-state">
        <i class="fas fa-broadcast-tower"></i>
        <h3>Canlı yayınlar yakında geliyor</h3>
        <p>Canlı yayın özelliği şu anda geliştirme aşamasındadır.</p>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>