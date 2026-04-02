# YouTube Clone - PHP & MySQL

XAMPP üzerinde çalışan tam özellikli YouTube klonu.

## Özellikler

- ✅ Kullanıcı kayıt ve giriş sistemi
- ✅ Video yükleme ve izleme
- ✅ Shorts yükleme ve izleme
- ✅ Beğeni / Beğenmeme sistemi
- ✅ Yorum yapma sistemi
- ✅ Abone olma sistemi
- ✅ İzleme geçmişi
- ✅ Daha sonra izle listesi
- ✅ Trendler
- ✅ Arama
- ✅ Kategoriler (Müzik, Oyun, Film, vb.)

## Kurulum

### 1. XAMPP Kurulumu

1. [XAMPP](https://www.apachefriends.org/) indirin ve kurun
2. XAMPP Control Panel'den Apache ve MySQL'i başlatın

### 2. Proje Kurulumu

1. Bu klasörü `C:\xampp\htdocs\youtube-clone-php` (Windows) veya `/opt/lampp/htdocs/youtube-clone-php` (Linux) konumuna kopyalayın

### 3. Veritabanı Kurulumu

1. Tarayıcınızdan `http://localhost/phpmyadmin` adresine gidin
2. SQL sekmesine tıklayın
3. `database.sql` dosyasının içeriğini kopyalayıp yapıştırın ve çalıştırın

### 4. Upload Klasörlerini Oluşturma ve İzin Verme (ÇOK ÖNEMLİ!)

**ADIM 1:** Klasörleri oluşturun
```
youtube-clone-php/assets/uploads/videos/
youtube-clone-php/assets/uploads/thumbnails/
youtube-clone-php/assets/uploads/shorts/
youtube-clone-php/assets/uploads/avatars/
```

**ADIM 2:** Windows'ta klasörlere yazma izni verin

1. `assets/uploads` klasörüne sağ tıklayın → **Özellikler**
2. **Güvenlik** sekmesine tıklayın
3. **Düzenle** butonuna tıklayın
4. **Ekle** butonuna tıklayın
5. `Everyone` yazıp **Tamam**'a basın
6. **Everyone** seçiliyken **Tam Denetim** kutusunu işaretleyin
7. **Uygula** → **Tamam**

**ADIM 3:** Aynı işlemi `videos`, `thumbnails`, `shorts`, `avatars` alt klasörleri için de tekrarlayın

**Linux/Mac için:**
```bash
chmod -R 777 assets/uploads/
```

### 5. Varsayılan Resimleri Ekleme

Upload klasörlerine varsayılan resimler ekleyin:
- `assets/uploads/avatars/default-avatar.png`
- `assets/uploads/thumbnails/default-thumbnail.jpg`
- `assets/uploads/thumbnails/default-short-thumbnail.jpg`

## Kullanım

1. Tarayıcınızdan `http://localhost/youtube-clone-php` adresine gidin
2. Hesap oluşturun veya giriş yapın
3. Video yüklemek için sağ üstteki kamera ikonuna tıklayın
4. Videoları izlemek için ana sayfadan veya arama yaparak bulun

## Dosya Yapısı

```
youtube-clone-php/
├── ajax/               # AJAX işlemleri
│   ├── like.php
│   ├── subscribe.php
│   ├── comment.php
│   ├── view.php
│   └── watch-later.php
├── assets/
│   ├── uploads/        # Yüklenen dosyalar
│   │   ├── videos/
│   │   ├── thumbnails/
│   │   ├── shorts/
│   │   └── avatars/
│   └── images/         # Statik resimler
├── includes/           # PHP bileşenleri
│   ├── config.php      # Veritabanı ve ayarlar
│   ├── header.php      # Header şablonu
│   ├── sidebar.php     # Sidebar şablonu
│   └── footer.php      # Footer şablonu
├── pages/              # Sayfalar
│   ├── login.php
│   ├── register.php
│   ├── logout.php
│   ├── upload.php
│   ├── upload-short.php
│   ├── watch.php
│   ├── shorts.php
│   ├── channel.php
│   ├── subscriptions.php
│   ├── history.php
│   ├── watch-later.php
│   ├── liked-videos.php
│   ├── my-videos.php
│   ├── playlists.php
│   ├── trending.php
│   ├── search.php
│   ├── music.php
│   ├── movies.php
│   ├── live.php
│   ├── gaming.php
│   └── podcasts.php
├── index.php           # Ana sayfa
├── database.sql        # Veritabanı şeması
└── README.md           # Bu dosya
```

## Veritabanı Tabloları

- `users` - Kullanıcı bilgileri
- `videos` - Video bilgileri
- `shorts` - Shorts bilgileri
- `likes` - Beğeniler
- `comments` - Yorumlar
- `subscriptions` - Abonelikler
- `watch_history` - İzleme geçmişi
- `watch_later` - Daha sonra izle listesi
- `playlists` - Oynatma listeleri
- `playlist_videos` - Oynatma listesi videoları
- `notifications` - Bildirimler

## Varsayılan Kullanıcı

- **Kullanıcı adı:** admin
- **E-posta:** admin@youtube.com
- **Şifre:** password (hashlenmiş)

## Notlar

- Maksimum video boyutu: 500MB
- Desteklenen video formatları: MP4, WebM, AVI
- Desteklenen resim formatları: JPEG, PNG, WebP

## Güvenlik

- Şifreler bcrypt ile hashlenir
- SQL injection koruması (PDO prepared statements)
- XSS koruması (htmlspecialchars)
- CSRF koruması eklenebilir