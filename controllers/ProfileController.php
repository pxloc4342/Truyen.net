<?php
class ProfileController extends Controller {
    
    public function __construct() {
        parent::__construct();
        // Kiểm tra đăng nhập
        if (empty($_SESSION['user_id'])) {
            $this->redirect(APP_URL . '/auth.php');
            return;
        }
    }
    
    public function index() {
        $user_id = $_SESSION['user_id'];
        $message = '';
        $message_type = '';
        
        // Lấy thông tin user
        $user = $this->db->fetch("SELECT * FROM users WHERE id = ?", [$user_id]);
        
        // Xử lý cập nhật profile
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $first_name = trim($_POST['first_name'] ?? '');
            $last_name = trim($_POST['last_name'] ?? '');
            $gender = $_POST['gender'] ?? '';
            $points = (int)($_POST['points'] ?? 0);
            
            // Xử lý upload avatar
            $avatar_path = $user['avatar']; // Giữ avatar cũ nếu không upload mới
            
            if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
                $upload_result = $this->handleAvatarUpload($_FILES['avatar']);
                if ($upload_result['success']) {
                    $avatar_path = $upload_result['path'];
                    // Xóa avatar cũ nếu có
                    if (!empty($user['avatar']) && file_exists($user['avatar'])) {
                        unlink($user['avatar']);
                    }
                } else {
                    $message = $upload_result['message'];
                    $message_type = 'error';
                }
            }
            
            if (empty($message)) {
                // Cập nhật thông tin
                $this->db->update('users', [
                    'first_name' => $first_name,
                    'last_name' => $last_name,
                    'gender' => $gender,
                    'points' => $points,
                    'avatar' => $avatar_path
                ], 'id = ?', [$user_id]);
                
                $_SESSION['profile_message'] = 'Cập nhật thông tin thành công!';
                $_SESSION['profile_message_type'] = 'success';
                
                // Redirect để hiển thị thông tin mới
                $this->redirect(APP_URL . '/profile');
                return;
            }
        }
        
        // Tính % hoàn thành profile
        $completed_fields = 0;
        $total_fields = 4; // first_name, last_name, gender, avatar
        
        if (!empty($user['first_name'])) $completed_fields++;
        if (!empty($user['last_name'])) $completed_fields++;
        if (!empty($user['gender'])) $completed_fields++;
        if (!empty($user['avatar'])) $completed_fields++;
        
        $completion_percentage = round(($completed_fields / $total_fields) * 100);
        
        // Lấy thông báo từ session
        $message = $_SESSION['profile_message'] ?? $message;
        $message_type = $_SESSION['profile_message_type'] ?? $message_type;
        
        // Xóa thông báo sau khi hiển thị
        unset($_SESSION['profile_message']);
        unset($_SESSION['profile_message_type']);
        
        $this->render('profile/index', [
            'user' => $user,
            'completion_percentage' => $completion_percentage,
            'message' => $message,
            'message_type' => $message_type,
            'title' => 'Hồ sơ cá nhân'
        ]);
    }
    
    private function handleAvatarUpload($file) {
        $upload_dir = 'uploads/avatars/';
        
        // Tạo thư mục nếu chưa có
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        
        // Kiểm tra kích thước file (max 5MB)
        $max_size = 5 * 1024 * 1024; // 5MB
        if ($file['size'] > $max_size) {
            return ['success' => false, 'message' => 'File quá lớn. Kích thước tối đa là 5MB.'];
        }
        
        // Kiểm tra định dạng file
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $file_type = mime_content_type($file['tmp_name']);
        
        if (!in_array($file_type, $allowed_types)) {
            return ['success' => false, 'message' => 'Định dạng file không được hỗ trợ. Chỉ chấp nhận JPG, PNG, GIF, WEBP.'];
        }
        
        // Tạo tên file unique
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = 'avatar_' . $_SESSION['user_id'] . '_' . time() . '.' . $extension;
        $filepath = $upload_dir . $filename;
        
        // Debug: Log thông tin upload
        error_log("Upload file: " . $file['name']);
        error_log("Upload path: " . $filepath);
        error_log("File size: " . $file['size']);
        error_log("File type: " . $file_type);
        
        // Upload file
        if (move_uploaded_file($file['tmp_name'], $filepath)) {
            error_log("Upload success: " . $filepath);
            return ['success' => true, 'path' => $filepath];
        } else {
            error_log("Upload failed: " . $filepath);
            return ['success' => false, 'message' => 'Không thể upload file. Vui lòng thử lại.'];
        }
    }
    
    public function changePassword() {
        $user_id = $_SESSION['user_id'];
        $error = '';
        $success = '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $current_password = $_POST['current_password'] ?? '';
            $new_password = $_POST['new_password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';
            
            // Lấy user hiện tại
            $user = $this->db->fetch("SELECT * FROM users WHERE id = ?", [$user_id]);
            
            if (!password_verify($current_password, $user['password'])) {
                $error = 'Mật khẩu hiện tại không đúng.';
            } elseif ($new_password !== $confirm_password) {
                $error = 'Mật khẩu mới không khớp.';
            } elseif (strlen($new_password) < 6) {
                $error = 'Mật khẩu mới phải có ít nhất 6 ký tự.';
            } else {
                $hash = password_hash($new_password, PASSWORD_DEFAULT);
                $this->db->update('users', ['password' => $hash], 'id = ?', [$user_id]);
                $success = 'Đổi mật khẩu thành công!';
            }
        }
        
        $this->render('profile/change_password', [
            'error' => $error,
            'success' => $success,
            'title' => 'Đổi mật khẩu'
        ]);
    }
}
?>
