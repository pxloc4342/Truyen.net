<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? APP_NAME ?></title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css?v=<?= time() ?>">
    <!-- Hero slider CSS -->
    <link rel="stylesheet" href="<?= APP_URL ?>/hero-slider.css?v=<?= time() ?>">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <!-- Top Navigation -->
        <nav class="navbar navbar-expand-lg navbar-dark">
            <div class="container">
                <!-- Logo -->
                <a class="navbar-brand fw-bold text-primary" href="<?= APP_URL ?>/">
                    <span class="logo-text" style="font-size:2.1rem; font-weight:700; letter-spacing:1px;">
                        <span style="color:#004E92;">Truyen</span><span style="color:#ffb300;">.net</span>
                    </span>
                </a>
                
                <!-- Mobile Toggle -->
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                
                <!-- Navigation -->
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item">
                            <a class="nav-link <?= $_SERVER['REQUEST_URI'] === '/' ? 'active' : '' ?>" href="<?= APP_URL ?>/">
                                <i class="fas fa-home me-1"></i>Trang chủ
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-tags me-1"></i>Thể loại
                            </a>
                            <ul class="dropdown-menu">
                                <?php
                                $categories = $this->db->fetchAll("SELECT * FROM categories ORDER BY name ASC LIMIT 10");
                                foreach ($categories as $category):
                                ?>
                                <li><a class="dropdown-item" href="<?= APP_URL ?>/the-loai/<?= $category['id'] ?>"><?= htmlspecialchars($category['name']) ?></a></li>
                                <?php endforeach; ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="<?= APP_URL ?>/the-loai">Xem tất cả</a></li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= APP_URL ?>/truyen-hot">
                                <i class="fas fa-fire me-1"></i>Truyện hot
                            </a>
                        </li>
                    </ul>
                    
                    <!-- User Menu -->
                    <ul class="navbar-nav align-items-center">
                        <!-- Dark Mode Toggle Icon -->
                        <li class="nav-item me-2">
                            <button id="darkModeToggle" class="btn btn-link nav-link p-0" style="font-size:1.5rem;" title="Chế độ tối/sáng">
                                <i id="darkModeIcon" class="fas fa-moon"></i>
                            </button>
                        </li>
                        <?php if (isset($_SESSION['admin_id'])): ?>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                    <i class="fas fa-user-shield me-1"></i><?= htmlspecialchars($_SESSION['admin_username']) ?> (Admin)
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="<?= APP_URL ?>/admin/dashboard">Dashboard</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="<?= APP_URL ?>/admin/logout">Đăng xuất</a></li>
                                </ul>
                            </li>
                        <?php elseif (isset($_SESSION['user_id'])): ?>
                            <?php
                            // Lấy thông tin user hiện tại
                            $current_user = $this->db->fetch("SELECT * FROM users WHERE id = ?", [$_SESSION['user_id']]);
                            $display_name = '';
                            if (!empty($current_user['first_name']) && !empty($current_user['last_name'])) {
                                $display_name = $current_user['first_name'] . ' ' . $current_user['last_name'];
                            } elseif (!empty($current_user['first_name'])) {
                                $display_name = $current_user['first_name'];
                            } elseif (!empty($current_user['last_name'])) {
                                $display_name = $current_user['last_name'];
                            } else {
                                $display_name = $current_user['username'] ?? $_SESSION['username'];
                            }
                            ?>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown">
                                    <?php if (!empty($current_user['avatar']) && file_exists($current_user['avatar'])): ?>
                                        <img src="<?= APP_URL . '/' . $current_user['avatar'] ?>" alt="Avatar" style="width: 24px; height: 24px; border-radius: 50%; object-fit: cover; margin-right: 8px;">
                                    <?php else: ?>
                                        <i class="fas fa-user-circle me-1"></i>
                                    <?php endif; ?>
                                    <?= htmlspecialchars($display_name) ?>
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="<?= APP_URL ?>/profile">Hồ sơ</a></li>
                                    <li><a class="dropdown-item" href="<?= APP_URL ?>/yeu-thich">Yêu thích</a></li>
                                    <li><a class="dropdown-item" href="<?= APP_URL ?>/lich-su-doc">Lịch sử đọc truyện</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="<?= APP_URL ?>/dang-xuat">Đăng xuất</a></li>
                                </ul>
                            </li>
                        <?php else: ?>
                            <li class="nav-item">
                                <a class="nav-link" href="<?= APP_URL ?>/auth.php">
                                    <i class="fas fa-sign-in-alt me-1"></i>Đăng nhập
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="<?= APP_URL ?>/auth.php#register">
                                    <i class="fas fa-user-plus me-1"></i>Đăng ký
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </nav>
        
        <!-- Large Search Bar -->
        <div class="search-hero py-4 bg-light">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8 col-md-10">
                        <form method="GET" action="<?= APP_URL ?>/tim-kiem" class="search-form">
                            <div class="input-group input-group-lg">
                                <input class="form-control" 
                                       type="search" 
                                       name="q" 
                                       placeholder="Nhập tên truyện..." 
                                       value="<?= htmlspecialchars($keyword ?? $_GET['q'] ?? '') ?>"
                                       aria-label="Tìm kiếm truyện">
                                <button class="btn btn-primary" type="submit" style="min-width:48px"><i class="fas fa-search"></i></button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        <?php if (isset($content)) echo $content; ?>
    </main>

    <!-- Footer mới -->
    <footer class="footer-custom mt-5">
      <div class="container py-4">
        <div class="row align-items-start">
          <div class="col-md-6 mb-4 mb-md-0">
            <div class="d-flex align-items-center mb-3">
              <span class="footer-logo fw-bold" style="font-size:2rem;">
                <span style="color:#004E92;">Truyen</span><span style="color:#ffb300;">.net</span>
              </span>
            </div>
            <ul class="list-unstyled text-light small mb-3">
              <li>Quyền riêng tư</li>
              <li>Bản quyền</li>
              <li>Liên hệ</li>
              <li>Chính sách bảo mật</li>
              <li>Quy định nội dung</li>
              <li>Điều khoản sử dụng</li>
            </ul>
            <hr class="border-secondary my-2">
            <div class="text-light small">
              Liên hệ: truyen.net@gmail.com<br>
              Copyright © 2024 Truyen.net
            </div>
          </div>
          <div class="col-md-6">
            <h5 class="text-white mb-3">Từ khóa</h5>
            <div class="footer-tags d-flex flex-wrap gap-2">
              <a class="footer-badge" href="<?= APP_URL ?>/tim-kiem?q=Truyện+tranh">Truyện tranh</a>
              <a class="footer-badge" href="<?= APP_URL ?>/tim-kiem?q=Truyện+tranh+online">Truyện tranh online</a>
              <a class="footer-badge" href="<?= APP_URL ?>/tim-kiem?q=Đọc+truyện+tranh">Đọc truyện tranh</a>
              <a class="footer-badge" href="<?= APP_URL ?>/tim-kiem?q=Truyện+tranh+hot">Truyện tranh hot</a>
              <a class="footer-badge" href="<?= APP_URL ?>/tim-kiem?q=Truyện+tranh+hay">Truyện tranh hay</a>
              <a class="footer-badge" href="<?= APP_URL ?>/tim-kiem?q=Truyện+ngôn+tình">Truyện ngôn tình</a>
              <a class="footer-badge" href="<?= APP_URL ?>/tim-kiem?q=Manhwa">Manhwa</a>
              <a class="footer-badge" href="<?= APP_URL ?>/tim-kiem?q=Manga">Manga</a>
              <a class="footer-badge" href="<?= APP_URL ?>/tim-kiem?q=Manhua">Manhua</a>
              <a class="footer-badge" href="<?= APP_URL ?>/tim-kiem?q=truyenqq">truyenqq</a>
              <a class="footer-badge" href="<?= APP_URL ?>/tim-kiem?q=mi2manga">mi2manga</a>
              <a class="footer-badge" href="<?= APP_URL ?>/tim-kiem?q=doctruyen3q">doctruyen3q</a>
              <a class="footer-badge" href="<?= APP_URL ?>/tim-kiem?q=toptruyen">toptruyen</a>
              <a class="footer-badge" href="<?= APP_URL ?>/tim-kiem?q=cmanga">cmanga</a>
              <a class="footer-badge" href="<?= APP_URL ?>/tim-kiem?q=vlogtruyen">vlogtruyen</a>
              <a class="footer-badge" href="<?= APP_URL ?>/tim-kiem?q=blogtruyen">blogtruyen</a>
              <a class="footer-badge" href="<?= APP_URL ?>/tim-kiem?q=truyentranhaudio">truyentranhaudio</a>
              <a class="footer-badge" href="<?= APP_URL ?>/tim-kiem?q=vcomi">vcomi</a>
            </div>
          </div>
        </div>
      </div>
      <button id="backToTop" class="btn btn-outline-light rounded-3 shadow-sm position-fixed" style="right:24px;bottom:24px;z-index:999;display:none;">
        <i class="fas fa-chevron-up" style="color:#004E92;"></i>
      </button>
    </footer>
    <style>
      .footer-custom {
        background: #232323;
        color: #eee;
        border-radius: 0 0 16px 16px;
        box-shadow: 0 -2px 16px rgba(0,0,0,0.08);
        margin-top: 3rem;
      }
      .footer-logo {
        font-family: 'Segoe UI', 'Arial', sans-serif;
        letter-spacing: 1px;
        user-select: none;
      }
      .footer-tags {
        gap: 0.5rem;
      }
      .footer-badge {
        display: inline-block;
        border: 1px solid #fff3;
        color: #fff;
        background: transparent;
        border-radius: 8px;
        padding: 0.3em 1em;
        font-size: 1em;
        margin-bottom: 0.3em;
        transition: background 0.2s, color 0.2s, border-color 0.2s;
        cursor: pointer;
      }
      .footer-badge:hover {
        background: #004E92;
        color: #232323;
        border-color: #004E92;
      }
      #backToTop {
        background: #232323;
        border: 1px solid #004E92;
        transition: background 0.2s;
      }
      #backToTop:hover {
        background: #004E92;
        border-color: #004E92;
      }
      @media (max-width: 768px) {
        .footer-custom { border-radius: 0; }
        .footer-logo { font-size: 1.3rem; }
      }
      .navbar.bg-white {
        background: linear-gradient(45deg, #00A389, #004E92) !important;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      }
      .navbar .navbar-brand, .navbar .nav-link, .navbar .dropdown-item {
        color: #fff !important;
      }
      .navbar .nav-link:hover, .navbar .nav-link.active {
        color: #ffb300 !important;
      }
    </style>
    <script>
      // Hiện nút cuộn lên đầu trang khi cuộn xuống
      const backToTop = document.getElementById('backToTop');
      window.addEventListener('scroll', function() {
        if(window.scrollY > 200) backToTop.style.display = 'block';
        else backToTop.style.display = 'none';
      });
      backToTop.onclick = () => window.scrollTo({top:0,behavior:'smooth'});

      // Dark Mode Toggle Logic
      const darkModeToggle = document.getElementById('darkModeToggle');
      const darkModeIcon = document.getElementById('darkModeIcon');
      const body = document.body;
      // Check localStorage
      function setDarkMode(on) {
        if (on) {
          body.classList.add('dark-mode');
          darkModeIcon.classList.remove('fa-moon');
          darkModeIcon.classList.add('fa-sun');
        } else {
          body.classList.remove('dark-mode');
          darkModeIcon.classList.remove('fa-sun');
          darkModeIcon.classList.add('fa-moon');
        }
      }
      function getDarkMode() {
        return localStorage.getItem('darkMode') === 'true';
      }
      // Init on load
      setDarkMode(getDarkMode());
      // Toggle event
      darkModeToggle.addEventListener('click', function() {
        const isDark = !getDarkMode();
        localStorage.setItem('darkMode', isDark);
        setDarkMode(isDark);
      });
    </script>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.js"></script>
    <script src="<?= APP_URL ?>/assets/js/main.js"></script>
</body>
</html> 