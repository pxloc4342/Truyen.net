<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?> - <?= APP_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .profile-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        .sidebar {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            height: fit-content;
        }
        .sidebar-item {
            padding: 15px 20px;
            margin: 5px 0;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
            border: none;
            background: none;
            width: 100%;
            text-align: left;
        }
        .sidebar-item.active {
            background: #ff9800;
            color: white;
        }
        .sidebar-item:hover:not(.active) {
            background: #e9ecef;
        }
        .main-content {
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .avatar-section {
            text-align: center;
            margin-bottom: 30px;
        }
        .avatar-placeholder {
            width: 100px;
            height: 100px;
            background: #e9ecef;
            border-radius: 50%;
            margin: 0 auto 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            color: #6c757d;
            overflow: hidden;
        }
        .avatar-placeholder img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .choose-image-btn {
            background: #e91e63;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
        }
        .warning-text {
            font-size: 12px;
            color: #666;
            margin-top: 10px;
        }
        .progress-section {
            margin: 30px 0;
        }
        .progress-bar-custom {
            height: 20px;
            background: #e9ecef;
            border-radius: 10px;
            overflow: hidden;
        }
        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #ff9800, #ff5722);
            transition: width 0.3s;
        }
        .level-text {
            font-size: 14px;
            font-weight: bold;
        }
        .form-section {
            margin: 30px 0;
        }
        .form-section h4 {
            color: #333;
            margin-bottom: 20px;
            font-weight: bold;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            font-weight: 500;
            margin-bottom: 5px;
        }
        .form-control {
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 10px;
        }
        .form-control:focus {
            border-color: #ff9800;
            box-shadow: 0 0 0 0.2rem rgba(255, 152, 0, 0.25);
        }
        .radio-group {
            display: flex;
            gap: 20px;
        }
        .radio-item {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .btn-save {
            background: #ff9800;
            color: white;
            border: none;
            padding: 10px 30px;
            border-radius: 5px;
            cursor: pointer;
        }
        .btn-save:hover {
            background: #f57c00;
        }
    </style>
</head>
<body style="background: #f5f5f5;">
    <div class="profile-container">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3">
                <div class="sidebar">
                    <button class="sidebar-item active" onclick="showSection('profile')">
                        <i class="fas fa-user me-2"></i>Quản lý tài khoản
                    </button>
                    <button class="sidebar-item" onclick="showSection('password')">
                        <i class="fas fa-key me-2"></i>Đổi mật khẩu
                    </button>
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-9">
                <div class="main-content">
                    <!-- Profile Section -->
                    <div id="profile-section">
                        <!-- Avatar Section -->
                        <div class="avatar-section">
                            <div class="avatar-placeholder" id="avatar-display">
                                <?php if (!empty($user['avatar']) && file_exists($user['avatar'])): ?>
                                    <img src="<?= APP_URL . '/' . $user['avatar'] ?>" alt="Avatar" style="width: 100%; height: 100%; border-radius: 50%; object-fit: cover;">
                                <?php else: ?>
                                    <i class="fas fa-user"></i>
                                <?php endif; ?>
                            </div>
                            <input type="file" id="avatar-input" name="avatar" accept="image/*" style="display: none;" onchange="previewAvatar(this)">
                            <button type="button" class="choose-image-btn" onclick="document.getElementById('avatar-input').click()">Chọn hình</button>
                            <div class="warning-text">
                                Dùng hình 18+ sẽ bị khóa tài khoản vĩnh viễn.
                            </div>
                        </div>
                        
                        <!-- Progress Section -->
                        <div class="progress-section">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="level-text">Cấp 1</span>
                                <span class="level-text"><?= $completion_percentage ?>%</span>
                                <span class="level-text">Cấp 2</span>
                            </div>
                            <div class="progress-bar-custom">
                                <div class="progress-fill" style="width: <?= $completion_percentage ?>%"></div>
                            </div>
                        </div>
                        
                        <!-- Messages -->
                        <?php if (!empty($message)): ?>
                            <div class="alert alert-<?= $message_type === 'success' ? 'success' : 'danger' ?> alert-dismissible fade show" role="alert">
                                <?= htmlspecialchars($message) ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Account Information -->
                        <div class="form-section">
                            <h4>Thông tin tài khoản</h4>
                            <form method="POST" enctype="multipart/form-data">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Điểm:</label>
                                            <input type="number" class="form-control" name="points" value="<?= $user['points'] ?? 0 ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Email:</label>
                                            <input type="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" readonly>
                                        </div>
                                    </div>
                                </div>
                                
                                <h4>Thông tin cá nhân</h4>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Họ:</label>
                                            <input type="text" class="form-control" name="last_name" value="<?= htmlspecialchars($user['last_name'] ?? '') ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Tên:</label>
                                            <input type="text" class="form-control" name="first_name" value="<?= htmlspecialchars($user['first_name'] ?? '') ?>">
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label>Giới tính:</label>
                                    <div class="radio-group">
                                        <div class="radio-item">
                                            <input type="radio" name="gender" value="male" id="male" <?= ($user['gender'] ?? '') === 'male' ? 'checked' : '' ?>>
                                            <label for="male">Nam</label>
                                        </div>
                                        <div class="radio-item">
                                            <input type="radio" name="gender" value="female" id="female" <?= ($user['gender'] ?? '') === 'female' ? 'checked' : '' ?>>
                                            <label for="female">Nữ</label>
                                        </div>
                                    </div>
                                </div>
                                
                                <button type="submit" class="btn-save">Lưu thay đổi</button>
                            </form>
                        </div>
                    </div>
                    
                    <!-- Password Section -->
                    <div id="password-section" style="display: none;">
                        <div class="form-section">
                            <h4>Đổi mật khẩu</h4>
                            <form method="POST" action="<?= APP_URL ?>/profile/change-password">
                                <div class="form-group">
                                    <label>Mật khẩu hiện tại:</label>
                                    <input type="password" class="form-control" name="current_password" required>
                                </div>
                                <div class="form-group">
                                    <label>Mật khẩu mới:</label>
                                    <input type="password" class="form-control" name="new_password" required>
                                </div>
                                <div class="form-group">
                                    <label>Xác nhận mật khẩu mới:</label>
                                    <input type="password" class="form-control" name="confirm_password" required>
                                </div>
                                <button type="submit" class="btn-save">Đổi mật khẩu</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        function showSection(section) {
            // Hide all sections
            document.getElementById('profile-section').style.display = 'none';
            document.getElementById('password-section').style.display = 'none';
            
            // Remove active class from all buttons
            document.querySelectorAll('.sidebar-item').forEach(item => {
                item.classList.remove('active');
            });
            
            // Show selected section
            document.getElementById(section + '-section').style.display = 'block';
            
            // Add active class to clicked button
            event.target.classList.add('active');
        }
        
        function previewAvatar(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const avatarDisplay = document.getElementById('avatar-display');
                    avatarDisplay.innerHTML = '<img src="' + e.target.result + '" alt="Avatar Preview" style="width: 100%; height: 100%; border-radius: 50%; object-fit: cover;">';
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>
</html>
