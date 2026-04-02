<?php
require_once __DIR__ . '/../includes/config.php';

// Oturumu sonlandır
session_destroy();

// Ana sayfaya yönlendir
header("Location: " . SITE_URL . "/index.php");
exit;
?>