<?php
session_start();
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/core/Database.php';
$error = '';
$success = '';

// Xử lý đăng nhập
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['username'], $_POST['password']) && !isset($_POST['confirm_password'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    if (!$username || !$password) {
        $error = 'Vui lòng nhập đầy đủ thông tin.';
    } else {
        $db = Database::getInstance();
        // Kiểm tra admin trước
        $admin = $db->fetch("SELECT * FROM admins WHERE email = ?", [$username]);
        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'] ?? $admin['email'];
            $_SESSION['admin_email'] = $admin['email'];
            header('Location: /WebTruyenTranh/admin/dashboard');
            exit;
        }
        
        // Kiểm tra user
        $user = $db->fetch("SELECT * FROM users WHERE username = ? OR email = ?", [$username, $username]);
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            header('Location: /WebTruyenTranh/');
            exit;
        } else {
            $error = 'Tên đăng nhập hoặc mật khẩu không đúng.';
            // Không chuyển hướng, để hiển thị lỗi trên cùng trang
        }
    }
}

// Xử lý đăng ký
if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['username'], $_POST['email'], $_POST['password'], $_POST['confirm_password'])
) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];
    
    if (!$username || !$email || !$password || !$confirm) {
        $error = 'Vui lòng nhập đầy đủ thông tin.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Email không hợp lệ.';
    } elseif ($password !== $confirm) {
        $error = 'Mật khẩu nhập lại không khớp.';
    } else {
        $db = Database::getInstance();
        
        // Kiểm tra username đã tồn tại
        $existingUser = $db->fetch("SELECT * FROM users WHERE username = ?", [$username]);
        if ($existingUser) {
            $error = 'Tên đăng nhập đã được sử dụng.';
        } else {
            // Kiểm tra email đã tồn tại
            $existingEmail = $db->fetch("SELECT * FROM users WHERE email = ?", [$email]);
            if ($existingEmail) {
                $error = 'Email đã được sử dụng.';
            } else {
                // Tạo user mới
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $result = $db->insert('users', [
                    'username' => $username,
                    'email' => $email,
                    'password' => $hash
                ]);
                
                if ($result) {
                    // Tự động đăng nhập sau khi đăng ký thành công
                    $_SESSION['user_id'] = $result;
                    $_SESSION['username'] = $username;
                    $_SESSION['email'] = $email;
                    
                    // Chuyển hướng về trang chủ
                    header('Location: /WebTruyenTranh/');
                    exit;
                } else {
                    $error = 'Có lỗi xảy ra khi tạo tài khoản.';
                }
            }
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <title>Authentication</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="stylesheet" href="https://unicons.iconscout.com/release/v2.1.9/css/unicons.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.0/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/auth.css">
</head>
<body>
  <?php if (!empty($_SESSION['error_message'])): ?>
    <div style="margin: 0 auto; max-width: 420px; margin-top: 24px;" class="alert alert-danger text-center">
      <?= htmlspecialchars($_SESSION['error_message']) ?>
    </div>
    <?php unset($_SESSION['error_message']); ?>
  <?php elseif ($error): ?>
    <div style="margin: 0 auto; max-width: 420px; margin-top: 24px;" class="alert alert-danger text-center">
      <?= htmlspecialchars($error) ?>
    </div>
  <?php elseif ($success): ?>
    <div style="margin: 0 auto; max-width: 420px; margin-top: 24px;" class="alert alert-success text-center">
      <?= htmlspecialchars($success) ?>
    </div>
  <?php endif; ?>
  <a href="/WebTruyenTranh/" class="btn btn-home btn-outline-primary" style="font-weight:500; font-size:12px; padding:2px 12px; border-radius:8px; height:32px; line-height:28px; position:absolute; top:8px; left:8px; z-index:1000;">TRANG CHỦ</a>
  <div class="section">
    <div class="container">
      <div class="row full-height justify-content-center">
        <div class="col-12 text-center align-self-center py-5">
          <div class="section pb-5 pt-5 pt-sm-2 text-center">
            <h6 class="mb-0 pb-3"><span id="login-tab">Đăng nhập </span><span id="register-tab">Đăng ký</span></h6>
            <input class="checkbox" type="checkbox" id="reg-log" name="reg-log"/>
            <label for="reg-log"></label>
            <div class="card-3d-wrap mx-auto">
              <div class="card-3d-wrapper">
                <div class="card-front">
                  <div class="center-wrap">
                    <div class="section text-center">
                      <h4 class="mb-4 pb-3">Đăng nhập</h4>
                      <form method="POST" action="">
                        <div class="form-group">
                          <input type="text" class="form-style" name="username" placeholder="Email đăng nhập" required>
                          <i class="input-icon uil uil-at"></i>
                        </div>  
                        <div class="form-group mt-2">
                          <input type="password" class="form-style" name="password" placeholder="Mật khẩu" required>
                          <i class="input-icon uil uil-lock-alt"></i>
                        </div>
                        <button type="submit" class="btn mt-4">Đăng nhập</button>
                      </form>
                      <p class="mb-0 mt-4 text-center"><a href="#" class="link">Quên mật khẩu?</a></p>
                    </div>
                  </div>
                </div>
                <div class="card-back">
                  <div class="center-wrap">
                    <div class="section text-center">
                      <h4 class="mb-3 pb-3">Đăng ký</h4>
                      <form method="POST" action="auth.php#register">
                        <div class="form-group">
                          <input type="text" class="form-style" name="username" placeholder="Tên đăng nhập" required>
                          <i class="input-icon uil uil-user"></i>
                        </div>
                        <div class="form-group mt-2">
                          <input type="email" class="form-style" name="email" placeholder="Gmail" required>
                          <i class="input-icon uil uil-at"></i>
                        </div>
                        <div class="form-group mt-2">
                          <input type="password" class="form-style" name="password" placeholder="Mật khẩu" required>
                          <i class="input-icon uil uil-lock-alt"></i>
                        </div>
                        <div class="form-group mt-2">
                          <input type="password" class="form-style" name="confirm_password" placeholder="Xác nhận mật khẩu" required>
                          <i class="input-icon uil uil-lock-alt"></i>
                        </div>
                        <button type="submit" class="btn mt-4">Đăng ký</button>
                      </form>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
<script>
  const regLogCheckbox = document.getElementById('reg-log');
  const loginTab = document.getElementById('login-tab');
  const registerTab = document.getElementById('register-tab');
  function updateTabShadow() {
    if (!regLogCheckbox.checked) {
      loginTab.classList.add('tab-active');
      registerTab.classList.remove('tab-active');
    } else {
      loginTab.classList.remove('tab-active');
      registerTab.classList.add('tab-active');
    }
  }
  loginTab.onclick = function() {
    regLogCheckbox.checked = false;
    updateTabShadow();
  };
  registerTab.onclick = function() {
    regLogCheckbox.checked = true;
    updateTabShadow();
  };
  regLogCheckbox.addEventListener('change', updateTabShadow);
  // Tự động chuyển sang tab Đăng ký nếu có #register trên URL
  if (window.location.hash === '#register') {
    regLogCheckbox.checked = true;
  }
  
  // Nếu có lỗi đăng nhập, đảm bảo hiển thị tab đăng nhập
  <?php if ($error && !isset($_POST['confirm_password'])): ?>
    regLogCheckbox.checked = false;
  <?php endif; ?>
  
  updateTabShadow();
</script>
</body>
</html> 