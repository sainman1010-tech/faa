<?php
require_once __DIR__ . '/config.php';
$currentUser = getCurrentUser();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' : ''; ?>YouTube Clone</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --bg-primary: #0f0f0f;
            --bg-secondary: #1a1a1a;
            --bg-tertiary: #272727;
            --text-primary: #f1f1f1;
            --text-secondary: #aaaaaa;
            --accent-color: #ff0000;
            --accent-hover: #cc0000;
            --border-color: #303030;
            --hover-bg: #2a2a2a;
            --input-bg: #121212;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Roboto', sans-serif;
            background-color: var(--bg-primary);
            color: var(--text-primary);
            min-height: 100vh;
        }
        
        /* Header Styles */
        .header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 56px;
            background-color: var(--bg-primary);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 16px;
            z-index: 1000;
            border-bottom: 1px solid var(--border-color);
        }
        
        .header-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        
        .menu-btn {
            background: none;
            border: none;
            color: var(--text-primary);
            font-size: 18px;
            cursor: pointer;
            padding: 8px;
            border-radius: 50%;
            transition: background-color 0.2s;
        }
        
        .menu-btn:hover {
            background-color: var(--hover-bg);
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 2px;
            text-decoration: none;
            color: var(--text-primary);
            font-weight: 700;
            font-size: 20px;
        }
        
        .logo-icon {
            color: var(--accent-color);
            font-size: 24px;
        }
        
        .logo-text {
            letter-spacing: -1px;
        }
        
        .logo-country {
            font-size: 10px;
            color: var(--text-secondary);
            margin-left: 2px;
            margin-top: -8px;
        }
        
        .header-center {
            display: flex;
            align-items: center;
            flex: 0 1 640px;
            max-width: 640px;
        }
        
        .search-container {
            display: flex;
            flex: 1;
            height: 40px;
        }
        
        .search-input {
            flex: 1;
            background-color: var(--input-bg);
            border: 1px solid var(--border-color);
            border-right: none;
            border-radius: 20px 0 0 20px;
            padding: 0 16px;
            color: var(--text-primary);
            font-size: 16px;
            outline: none;
        }
        
        .search-input:focus {
            border-color: #1c62b9;
        }
        
        .search-input::placeholder {
            color: var(--text-secondary);
        }
        
        .search-btn {
            width: 64px;
            background-color: var(--bg-tertiary);
            border: 1px solid var(--border-color);
            border-radius: 0 20px 20px 0;
            color: var(--text-primary);
            cursor: pointer;
            transition: background-color 0.2s;
        }
        
        .search-btn:hover {
            background-color: var(--hover-bg);
        }
        
        .voice-btn {
            width: 40px;
            height: 40px;
            background-color: var(--bg-tertiary);
            border: none;
            border-radius: 50%;
            color: var(--text-primary);
            margin-left: 12px;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        
        .voice-btn:hover {
            background-color: var(--hover-bg);
        }
        
        .header-right {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .header-btn {
            width: 40px;
            height: 40px;
            background: none;
            border: none;
            color: var(--text-primary);
            font-size: 18px;
            cursor: pointer;
            border-radius: 50%;
            transition: background-color 0.2s;
            position: relative;
        }
        
        .header-btn:hover {
            background-color: var(--hover-bg);
        }
        
        .notification-badge {
            position: absolute;
            top: 4px;
            right: 4px;
            background-color: var(--accent-color);
            color: white;
            font-size: 10px;
            padding: 2px 5px;
            border-radius: 10px;
            font-weight: 500;
        }
        
        .user-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            object-fit: cover;
            cursor: pointer;
        }
        
        .login-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            background: transparent;
            border: 1px solid var(--border-color);
            color: #3ea6ff;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            transition: background-color 0.2s;
        }
        
        .login-btn:hover {
            background-color: rgba(62, 166, 255, 0.1);
        }
        
        /* Main Layout */
        .main-container {
            display: flex;
            margin-top: 56px;
            min-height: calc(100vh - 56px);
        }
        
        /* Sidebar Styles */
        .sidebar {
            position: fixed;
            left: 0;
            top: 56px;
            bottom: 0;
            width: 240px;
            background-color: var(--bg-primary);
            overflow-y: auto;
            padding: 12px 0;
            z-index: 100;
        }
        
        .sidebar::-webkit-scrollbar {
            width: 8px;
        }
        
        .sidebar::-webkit-scrollbar-track {
            background: transparent;
        }
        
        .sidebar::-webkit-scrollbar-thumb {
            background: transparent;
            border-radius: 4px;
        }
        
        .sidebar:hover::-webkit-scrollbar-thumb {
            background: #717171;
        }
        
        .sidebar-section {
            padding: 8px 0;
            border-bottom: 1px solid var(--border-color);
        }
        
        .sidebar-section:last-child {
            border-bottom: none;
        }
        
        .sidebar-item {
            display: flex;
            align-items: center;
            gap: 24px;
            padding: 10px 24px;
            color: var(--text-primary);
            text-decoration: none;
            font-size: 14px;
            transition: background-color 0.2s;
        }
        
        .sidebar-item:hover {
            background-color: var(--hover-bg);
        }
        
        .sidebar-item.active {
            background-color: var(--hover-bg);
            font-weight: 500;
        }
        
        .sidebar-item i {
            font-size: 20px;
            width: 24px;
            text-align: center;
        }
        
        .sidebar-title {
            padding: 8px 24px;
            font-size: 16px;
            font-weight: 500;
            color: var(--text-primary);
        }
        
        .sidebar-subtitle {
            padding: 8px 24px;
            font-size: 14px;
            color: var(--text-secondary);
        }
        
        /* Content Area */
        .content {
            margin-left: 240px;
            padding: 24px;
            flex: 1;
            min-height: calc(100vh - 56px);
        }
        
        .content-full {
            margin-left: 0;
            padding: 24px;
            flex: 1;
            min-height: calc(100vh - 56px);
        }
        
        /* Responsive */
        @media (max-width: 1312px) {
            .sidebar {
                width: 72px;
            }
            
            .sidebar-item span,
            .sidebar-title,
            .sidebar-subtitle {
                display: none;
            }
            
            .sidebar-item {
                flex-direction: column;
                gap: 6px;
                padding: 16px 0;
                font-size: 10px;
            }
            
            .sidebar-item i {
                font-size: 20px;
            }
            
            .content {
                margin-left: 72px;
            }
        }
        
        @media (max-width: 768px) {
            .sidebar {
                display: none;
            }
            
            .content {
                margin-left: 0;
            }
            
            .header-center {
                display: none;
            }
        }
        
        /* Video Grid */
        .video-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 16px;
        }
        
        .video-card {
            cursor: pointer;
            transition: transform 0.2s;
        }
        
        .video-card:hover {
            transform: scale(1.02);
        }
        
        .video-thumbnail {
            position: relative;
            width: 100%;
            aspect-ratio: 16/9;
            border-radius: 12px;
            overflow: hidden;
            background-color: var(--bg-secondary);
        }
        
        .video-thumbnail img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .video-duration {
            position: absolute;
            bottom: 8px;
            right: 8px;
            background-color: rgba(0, 0, 0, 0.8);
            color: white;
            padding: 3px 6px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 500;
        }
        
        .video-info {
            display: flex;
            gap: 12px;
            padding: 12px 0;
        }
        
        .channel-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            object-fit: cover;
            flex-shrink: 0;
        }
        
        .video-details {
            flex: 1;
        }
        
        .video-title {
            font-size: 14px;
            font-weight: 500;
            line-height: 1.4;
            margin-bottom: 4px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .video-meta {
            font-size: 12px;
            color: var(--text-secondary);
        }
        
        .channel-name {
            display: flex;
            align-items: center;
            gap: 4px;
        }
        
        .verified-badge {
            color: var(--text-secondary);
            font-size: 12px;
        }
        
        /* Category Pills */
        .category-bar {
            display: flex;
            gap: 12px;
            padding: 12px 0;
            margin-bottom: 16px;
            overflow-x: auto;
            scrollbar-width: none;
        }
        
        .category-bar::-webkit-scrollbar {
            display: none;
        }
        
        .category-pill {
            background-color: var(--bg-tertiary);
            border: 1px solid var(--border-color);
            color: var(--text-primary);
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 14px;
            cursor: pointer;
            white-space: nowrap;
            transition: background-color 0.2s;
        }
        
        .category-pill:hover {
            background-color: var(--hover-bg);
        }
        
        .category-pill.active {
            background-color: var(--text-primary);
            color: var(--bg-primary);
        }
        
        /* Shorts Section */
        .shorts-section {
            margin-top: 32px;
        }
        
        .shorts-header {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 16px;
        }
        
        .shorts-header i {
            color: var(--accent-color);
            font-size: 24px;
        }
        
        .shorts-header h2 {
            font-size: 20px;
            font-weight: 600;
        }
        
        .shorts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 16px;
        }
        
        .short-card {
            cursor: pointer;
            transition: transform 0.2s;
        }
        
        .short-card:hover {
            transform: scale(1.02);
        }
        
        .short-thumbnail {
            position: relative;
            width: 100%;
            aspect-ratio: 9/16;
            border-radius: 12px;
            overflow: hidden;
            background-color: var(--bg-secondary);
        }
        
        .short-thumbnail img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .short-info {
            padding: 12px 0;
        }
        
        .short-title {
            font-size: 14px;
            font-weight: 500;
            line-height: 1.4;
            margin-bottom: 4px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .short-views {
            font-size: 12px;
            color: var(--text-secondary);
        }
        
        /* Auth Pages */
        .auth-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: calc(100vh - 56px);
            padding: 24px;
        }
        
        .auth-box {
            background-color: var(--bg-secondary);
            border-radius: 12px;
            padding: 48px;
            width: 100%;
            max-width: 450px;
            text-align: center;
        }
        
        .auth-logo {
            color: var(--accent-color);
            font-size: 48px;
            margin-bottom: 16px;
        }
        
        .auth-title {
            font-size: 24px;
            font-weight: 400;
            margin-bottom: 8px;
        }
        
        .auth-subtitle {
            font-size: 14px;
            color: var(--text-secondary);
            margin-bottom: 32px;
        }
        
        .auth-form {
            text-align: left;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-label {
            display: block;
            font-size: 12px;
            color: var(--text-secondary);
            margin-bottom: 8px;
        }
        
        .form-input {
            width: 100%;
            background-color: var(--input-bg);
            border: 1px solid var(--border-color);
            border-radius: 4px;
            padding: 12px 16px;
            color: var(--text-primary);
            font-size: 16px;
            outline: none;
        }
        
        .form-input:focus {
            border-color: #1c62b9;
        }
        
        .form-input::placeholder {
            color: var(--text-secondary);
        }
        
        .auth-btn {
            width: 100%;
            background-color: #1c62b9;
            border: none;
            color: white;
            padding: 12px;
            border-radius: 4px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        
        .auth-btn:hover {
            background-color: #1557a0;
        }
        
        .auth-links {
            margin-top: 24px;
            font-size: 14px;
        }
        
        .auth-links a {
            color: #3ea6ff;
            text-decoration: none;
        }
        
        .auth-links a:hover {
            text-decoration: underline;
        }
        
        .error-message {
            background-color: rgba(255, 0, 0, 0.1);
            border: 1px solid rgba(255, 0, 0, 0.3);
            color: #ff6b6b;
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 16px;
            font-size: 14px;
        }
        
        .success-message {
            background-color: rgba(0, 255, 0, 0.1);
            border: 1px solid rgba(0, 255, 0, 0.3);
            color: #51cf66;
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 16px;
            font-size: 14px;
        }
        
        /* Upload Page */
        .upload-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 24px;
        }
        
        .upload-area {
            border: 2px dashed var(--border-color);
            border-radius: 12px;
            padding: 48px;
            text-align: center;
            cursor: pointer;
            transition: border-color 0.2s;
        }
        
        .upload-area:hover {
            border-color: #3ea6ff;
        }
        
        .upload-area i {
            font-size: 64px;
            color: var(--text-secondary);
            margin-bottom: 16px;
        }
        
        .upload-area h3 {
            font-size: 18px;
            font-weight: 500;
            margin-bottom: 8px;
        }
        
        .upload-area p {
            font-size: 14px;
            color: var(--text-secondary);
        }
        
        .upload-form {
            margin-top: 32px;
        }
        
        /* Video Player Page */
        .video-player-container {
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 24px;
            max-width: 1600px;
            margin: 0 auto;
        }
        
        .main-video {
            width: 100%;
            aspect-ratio: 16/9;
            background-color: var(--bg-secondary);
            border-radius: 12px;
            overflow: hidden;
        }
        
        .main-video video {
            width: 100%;
            height: 100%;
        }
        
        .video-player-info {
            margin-top: 16px;
        }
        
        .video-player-title {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 12px;
        }
        
        .video-player-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 16px;
            border-bottom: 1px solid var(--border-color);
        }
        
        .channel-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .channel-details h4 {
            font-size: 16px;
            font-weight: 500;
        }
        
        .channel-details p {
            font-size: 12px;
            color: var(--text-secondary);
        }
        
        .action-buttons {
            display: flex;
            gap: 8px;
        }
        
        .action-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            background-color: var(--bg-tertiary);
            border: none;
            color: var(--text-primary);
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 14px;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        
        .action-btn:hover {
            background-color: var(--hover-bg);
        }
        
        .action-btn.active {
            background-color: var(--text-primary);
            color: var(--bg-primary);
        }
        
        .subscribe-btn {
            background-color: var(--text-primary);
            color: var(--bg-primary);
            border: none;
            padding: 10px 20px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        
        .subscribe-btn:hover {
            background-color: #e0e0e0;
        }
        
        .subscribe-btn.subscribed {
            background-color: var(--bg-tertiary);
            color: var(--text-primary);
        }
        
        .video-description {
            background-color: var(--bg-tertiary);
            border-radius: 12px;
            padding: 16px;
            margin-top: 16px;
        }
        
        .video-description p {
            font-size: 14px;
            line-height: 1.6;
        }
        
        .comments-section {
            margin-top: 24px;
        }
        
        .comments-header {
            font-size: 16px;
            font-weight: 500;
            margin-bottom: 16px;
        }
        
        .comment-form {
            display: flex;
            gap: 12px;
            margin-bottom: 24px;
        }
        
        .comment-input {
            flex: 1;
            background: transparent;
            border: none;
            border-bottom: 1px solid var(--border-color);
            color: var(--text-primary);
            padding: 8px 0;
            font-size: 14px;
            outline: none;
        }
        
        .comment-input:focus {
            border-bottom-color: var(--text-primary);
        }
        
        .comment-submit {
            background-color: #3ea6ff;
            border: none;
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 14px;
            cursor: pointer;
        }
        
        .comment {
            display: flex;
            gap: 12px;
            margin-bottom: 16px;
        }
        
        .comment-content h5 {
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 4px;
        }
        
        .comment-content h5 span {
            color: var(--text-secondary);
            font-weight: 400;
            margin-left: 8px;
        }
        
        .comment-content p {
            font-size: 14px;
            line-height: 1.4;
        }
        
        .comment-actions {
            display: flex;
            gap: 16px;
            margin-top: 8px;
        }
        
        .comment-action {
            display: flex;
            align-items: center;
            gap: 4px;
            background: none;
            border: none;
            color: var(--text-secondary);
            font-size: 12px;
            cursor: pointer;
        }
        
        .related-videos {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        
        .related-video {
            display: flex;
            gap: 12px;
            cursor: pointer;
        }
        
        .related-thumbnail {
            width: 168px;
            height: 94px;
            border-radius: 8px;
            overflow: hidden;
            flex-shrink: 0;
        }
        
        .related-thumbnail img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .related-info {
            flex: 1;
        }
        
        .related-title {
            font-size: 14px;
            font-weight: 500;
            line-height: 1.4;
            margin-bottom: 4px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .related-meta {
            font-size: 12px;
            color: var(--text-secondary);
        }
        
        /* Shorts Player */
        .shorts-player-container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: calc(100vh - 56px);
            background-color: var(--bg-primary);
        }
        
        .shorts-player {
            position: relative;
            width: 400px;
            height: calc(100vh - 80px);
            background-color: var(--bg-secondary);
            border-radius: 12px;
            overflow: hidden;
        }
        
        .shorts-player video {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .shorts-actions {
            position: absolute;
            right: 12px;
            bottom: 80px;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        
        .short-action {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
            background: none;
            border: none;
            color: var(--text-primary);
            cursor: pointer;
        }
        
        .short-action i {
            font-size: 24px;
            width: 48px;
            height: 48px;
            background-color: rgba(0, 0, 0, 0.6);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .short-action span {
            font-size: 12px;
        }
        
        .shorts-info {
            position: absolute;
            bottom: 20px;
            left: 16px;
            right: 80px;
        }
        
        .shorts-channel {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 8px;
        }
        
        .shorts-channel img {
            width: 32px;
            height: 32px;
            border-radius: 50%;
        }
        
        .shorts-channel span {
            font-size: 14px;
            font-weight: 500;
        }
        
        .shorts-title {
            font-size: 14px;
            line-height: 1.4;
        }
        
        /* Channel Page */
        .channel-header {
            position: relative;
            margin-bottom: 24px;
        }
        
        .channel-banner {
            width: 100%;
            height: 200px;
            background: linear-gradient(135deg, #1a1a1a 0%, #2a2a2a 100%);
            border-radius: 12px;
            overflow: hidden;
        }
        
        .channel-banner img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .channel-info-bar {
            display: flex;
            align-items: flex-end;
            gap: 24px;
            padding: 0 24px;
            margin-top: -50px;
        }
        
        .channel-avatar-large {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 4px solid var(--bg-primary);
            object-fit: cover;
        }
        
        .channel-details-large {
            flex: 1;
            padding-bottom: 16px;
        }
        
        .channel-details-large h1 {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 4px;
        }
        
        .channel-details-large p {
            font-size: 14px;
            color: var(--text-secondary);
        }
        
        .channel-actions {
            display: flex;
            gap: 12px;
            padding-bottom: 16px;
        }
        
        .channel-nav {
            display: flex;
            gap: 24px;
            border-bottom: 1px solid var(--border-color);
            margin-top: 24px;
        }
        
        .channel-nav-item {
            padding: 12px 0;
            color: var(--text-secondary);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            border-bottom: 2px solid transparent;
            transition: color 0.2s;
        }
        
        .channel-nav-item:hover {
            color: var(--text-primary);
        }
        
        .channel-nav-item.active {
            color: var(--text-primary);
            border-bottom-color: var(--text-primary);
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 64px 24px;
        }
        
        .empty-state i {
            font-size: 64px;
            color: var(--text-secondary);
            margin-bottom: 16px;
        }
        
        .empty-state h3 {
            font-size: 20px;
            font-weight: 500;
            margin-bottom: 8px;
        }
        
        .empty-state p {
            font-size: 14px;
            color: var(--text-secondary);
        }
        
        /* Modal */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.8);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 2000;
        }
        
        .modal-content {
            background-color: var(--bg-secondary);
            border-radius: 12px;
            padding: 24px;
            max-width: 500px;
            width: 90%;
        }
        
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
        }
        
        .modal-header h3 {
            font-size: 18px;
            font-weight: 500;
        }
        
        .modal-close {
            background: none;
            border: none;
            color: var(--text-primary);
            font-size: 20px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="header-left">
            <button class="menu-btn" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i>
            </button>
            <a href="<?php echo SITE_URL; ?>/index.php" class="logo">
                <i class="fab fa-youtube logo-icon"></i>
                <span class="logo-text">YouTube</span>
                <span class="logo-country">TR</span>
            </a>
        </div>
        
        <div class="header-center">
            <form action="<?php echo SITE_URL; ?>/pages/search.php" method="GET" class="search-container">
                <input type="text" name="q" class="search-input" placeholder="Ara" value="<?php echo isset($_GET['q']) ? sanitize($_GET['q']) : ''; ?>">
                <button type="submit" class="search-btn">
                    <i class="fas fa-search"></i>
                </button>
            </form>
            <button class="voice-btn">
                <i class="fas fa-microphone"></i>
            </button>
        </div>
        
        <div class="header-right">
            <?php if (isLoggedIn()): ?>
                <button class="header-btn" onclick="location.href='<?php echo SITE_URL; ?>/pages/upload.php'">
                    <i class="fas fa-video"></i>
                </button>
                <button class="header-btn">
                    <i class="fas fa-bell"></i>
                    <span class="notification-badge">9+</span>
                </button>
                <img src="<?php echo SITE_URL; ?>/assets/uploads/avatars/<?php echo $currentUser['avatar']; ?>" 
                     alt="Profil" class="user-avatar" 
                     onclick="location.href='<?php echo SITE_URL; ?>/pages/channel.php?id=<?php echo $currentUser['id']; ?>'">
            <?php else: ?>
                <a href="<?php echo SITE_URL; ?>/pages/login.php" class="login-btn">
                    <i class="far fa-user-circle"></i>
                    <span>Oturum aç</span>
                </a>
            <?php endif; ?>
        </div>
    </header>
    
    <div class="main-container">