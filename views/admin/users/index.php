<?php /** @var array $users */ ?>
<div class="container mt-4">
    <h2 class="mb-4">Quản lý người dùng</h2>
    <a href="<?= APP_URL ?>/admin/dashboard" class="btn btn-secondary mb-3">Quay lại Dashboard</a>
    <a href="<?= APP_URL ?>/admin/users/create" class="btn btn-primary mb-3 ms-2">Thêm người dùng</a>
    <table class="table table-bordered table-hover bg-white">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Tên đăng nhập</th>
                <th>Email</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($users as $user): ?>
            <tr>
                <td><?= $user['id'] ?></td>
                <td><?= htmlspecialchars($user['username']) ?></td>
                <td><?= htmlspecialchars($user['email']) ?></td>
                <td>
                    <a href="<?= APP_URL ?>/admin/users/edit/<?= $user['id'] ?>" class="btn btn-sm btn-warning">Sửa</a>
                    <a href="<?= APP_URL ?>/admin/users/delete/<?= $user['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Xóa người dùng này?')">Xóa</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div> 