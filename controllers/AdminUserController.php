<?php
class AdminUserController extends Controller {
    public function index() {
        $users = $this->db->fetchAll("SELECT * FROM users ORDER BY id DESC");
        $this->render('admin/users/index', [
            'users' => $users,
            'title' => 'Quản lý người dùng'
        ]);
    }
    public function create() {
        $error = '';
        if ($this->isPost()) {
            $username = trim($this->getPost('username'));
            $email = trim($this->getPost('email'));
            $password = $this->getPost('password');
            if (!$username || !$email || !$password) {
                $error = 'Vui lòng nhập đầy đủ thông tin.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Email không hợp lệ.';
            } else {
                $exists = $this->db->fetch("SELECT id FROM users WHERE username = ? OR email = ?", [$username, $email]);
                if ($exists) {
                    $error = 'Tên đăng nhập hoặc email đã tồn tại.';
                } else {
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    $this->db->insert('users', [
                        'username' => $username,
                        'email' => $email,
                        'password' => $hash
                    ]);
                    $this->redirect(APP_URL . '/admin/users');
                }
            }
        }
        $this->render('admin/users/create', [
            'error' => $error,
            'title' => 'Thêm người dùng'
        ]);
    }
    public function edit($id) {
        $user = $this->db->fetch("SELECT * FROM users WHERE id = ?", [$id]);
        if (!$user) {
            $this->render('errors/404', ['title' => 'Không tìm thấy user']);
            return;
        }
        $error = '';
        if ($this->isPost()) {
            $username = trim($this->getPost('username'));
            $email = trim($this->getPost('email'));
            if (!$username || !$email) {
                $error = 'Vui lòng nhập đầy đủ thông tin.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Email không hợp lệ.';
            } else {
                $exists = $this->db->fetch("SELECT id FROM users WHERE (username = ? OR email = ?) AND id != ?", [$username, $email, $id]);
                if ($exists) {
                    $error = 'Tên đăng nhập hoặc email đã tồn tại.';
                } else {
                    $this->db->query("UPDATE users SET username = ?, email = ? WHERE id = ?", [$username, $email, $id]);
                    $this->redirect(APP_URL . '/admin/users');
                }
            }
        }
        $this->render('admin/users/edit', [
            'user' => $user,
            'error' => $error,
            'title' => 'Sửa người dùng'
        ]);
    }
    public function delete($id) {
        $this->db->query("DELETE FROM users WHERE id = ?", [$id]);
        $this->redirect(APP_URL . '/admin/users');
    }
} 