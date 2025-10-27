<!-- Breadcrumb -->
<nav aria-label="breadcrumb" class="mt-4">
  <ol class="breadcrumb bg-white px-0">
    <li class="breadcrumb-item"><a href="<?= APP_URL ?>/">Trang chủ</a></li>
    <?php if (!empty($story['categories'])): ?>
      <li class="breadcrumb-item">
        <a href="<?= APP_URL ?>/the-loai/<?= $story['categories'][0]['id'] ?>">
          <?= htmlspecialchars($story['categories'][0]['name']) ?>
        </a>
      </li>
    <?php endif; ?>
    <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($story['title']) ?></li>
  </ol>
</nav>

<div class="container mt-4 story-detail">
  <div class="row">
    <!-- Cột trái: Ảnh bìa -->
    <div class="col-md-4 text-center mb-4 mb-md-0">
      <img src="<?= $story['thumbnail'] ? APP_URL . $story['thumbnail'] : APP_URL . '/assets/images/default_cover.jpg' ?>"
           alt="<?= htmlspecialchars($story['title']) ?>"
           class="img-fluid shadow-sm"
           style="max-width:180px; max-height:250px; border-radius:12px; object-fit:cover;">
    </div>
    <!-- Cột phải: Thông tin truyện -->
    <div class="col-md-8">
      <h1 class="fw-bold mb-2" style="font-size:2rem;"> <?= htmlspecialchars($story['title']) ?> </h1>
      <p class="fst-italic text-muted mb-2">
        <i class="fas fa-pen-nib me-1"></i> <?= htmlspecialchars($story['author']) ?>
      </p>
      <div class="mb-2">
        <?php if (!empty($story['categories'])): ?>
          <?php foreach ($story['categories'] as $category): ?>
            <span class="badge bg-primary me-1 mb-1"> <?= htmlspecialchars($category['name']) ?> </span>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
      <div class="mb-2">
        <?php
          $statusMap = [
            'ongoing' => ['Đang ra', 'success'],
            'completed' => ['Hoàn thành', 'danger'],
            'hiatus' => ['Tạm ngưng', 'warning']
          ];
          $status = $statusMap[$story['status']] ?? ['Đang ra', 'success'];
        ?>
        <span class="badge bg-<?= $status[1] ?>"> <?= $status[0] ?> </span>
      </div>
      <div class="mb-3">
        <div class="story-desc" style="max-height:7.5em; overflow:hidden; position:relative;">
          <?= nl2br(htmlspecialchars($story['description'])) ?>
        </div>
        <button class="btn btn-link p-0 mt-1" id="toggleDesc">Xem thêm...</button>
      </div>
      <?php if (!empty($story['categories'])): ?>
        <div class="mb-3">
          <?php foreach ($story['categories'] as $category): ?>
            <a href="<?= APP_URL ?>/the-loai/<?= $category['id'] ?>" class="category-pill me-1 mb-1"> <?= htmlspecialchars($category['name']) ?> </a>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
      <div class="d-flex gap-2 mb-3">
        <?php $firstChapterId = !empty($chapters) ? $chapters[0]['id'] : 1; ?>
        <a href="<?= APP_URL ?>/truyen/<?= $story['id'] ?>/chuong/<?= $firstChapterId ?>" class="btn btn-primary">
          <i class="fas fa-book-open me-1"></i> Đọc từ đầu
        </a>
        <a href="<?= APP_URL ?>/truyen/<?= $story['id'] ?>/chuong/moi-nhat" class="btn btn-outline-primary">
          <i class="fas fa-bolt me-1"></i> Đọc mới nhất
        </a>
      </div>
      <?php if (!empty($_SESSION['user_id'])): ?>
        <button type="button" id="favorite-btn" data-story-id="<?= $story['id'] ?>" data-is-favorite="<?= !empty($story['is_favorite']) ? '1' : '0' ?>" style="background:<?= !empty($story['is_favorite']) ? '#fff' : '#ff5e62' ?>;color:<?= !empty($story['is_favorite']) ? '#ff5e62' : '#fff' ?>;border:2px solid <?= !empty($story['is_favorite']) ? '#ff5e62' : 'transparent' ?>;padding:6px 18px;border-radius:8px;font-weight:600;box-shadow:0 2px 8px rgba(255,94,98,0.08);margin-bottom:12px;transition:background 0.2s, border 0.2s;cursor:pointer;">
          <?= !empty($story['is_favorite']) ? 'Đã yêu thích' : 'Yêu thích' ?>
        </button>
      <?php else: ?>
        <button type="button" onclick="alert('Bạn cần đăng nhập để sử dụng tính năng này!')" style="background:#ff5e62;color:#fff;border:none;padding:6px 18px;border-radius:8px;font-weight:600;box-shadow:0 2px 8px rgba(255,94,98,0.08);margin-bottom:12px;transition:background 0.2s;">Yêu thích</button>
      <?php endif; ?>
    </div>
  </div>

  <!-- Danh sách chương -->
  <div class="mt-5">
    <h4 class="mb-3">Danh sách chương</h4>
    <div class="table-responsive">
      <table class="table table-bordered align-middle bg-white">
        <thead class="table-light">
          <tr>
            <th style="width:60px;">#</th>
            <th>Tên chương</th>
            <th style="width:140px;">Ngày đăng</th>
            <th style="width:80px;"></th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($chapters)): ?>
            <?php foreach ($chapters as $i => $chapter): ?>
              <tr>
                <td><?= $i+1 ?></td>
                <td>
                  <a href="<?= APP_URL ?>/truyen/<?= $story['id'] ?>/chuong/<?= $chapter['id'] ?>" style="color: black; text-decoration: none;">
                    <?= htmlspecialchars($chapter['title'] ?: 'Chương ' . ($i+1)) ?>
                  </a>
                </td>
                <td><?= date('d/m/Y', strtotime($chapter['created_at'])) ?></td>
                <td>
                  <a href="<?= APP_URL ?>/truyen/<?= $story['id'] ?>/chuong/<?= $chapter['id'] ?>" class="btn btn-sm btn-outline-primary">Đọc</a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr><td colspan="4" class="text-center text-muted">Chưa có chương nào.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Form bình luận -->
<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-lg-10 col-md-12">
      <!-- Thông báo -->
      <?php if (!empty($_SESSION['success_message'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          <i class="fas fa-check-circle me-2"></i><?= htmlspecialchars($_SESSION['success_message']) ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['success_message']); ?>
      <?php endif; ?>
      
      <?php if (!empty($_SESSION['error_message'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <i class="fas fa-exclamation-circle me-2"></i><?= htmlspecialchars($_SESSION['error_message']) ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['error_message']); ?>
      <?php endif; ?>
      
      <!-- Form viết bình luận -->
      <div class="card shadow-sm border-0 rounded-4 mb-4">
        <div class="card-header bg-white border-0 rounded-top-4 pb-0">
          <h5 class="mb-0 text-primary"><i class="fas fa-comments me-2"></i>Bình luận truyện</h5>
        </div>
        <div class="card-body">
          <?php if (!empty($_SESSION['user_id'])): ?>
            <form method="POST" action="" class="d-flex align-items-end gap-2">
              <div class="flex-grow-1">
                <label for="comment_content" class="form-label visually-hidden">Nội dung bình luận</label>
                <div class="input-group input-group-lg">
                  <span class="input-group-text bg-white border-end-0"><i class="far fa-comment-dots text-primary"></i></span>
                  <textarea class="form-control border-start-0 rounded-end-4" id="comment_content" name="comment_content" rows="2" placeholder="Viết bình luận của bạn..." required style="resize:none;"></textarea>
                </div>
              </div>
              <button type="submit" class="btn btn-primary btn-lg rounded-4 px-4 shadow-sm" title="Gửi bình luận">
                <i class="fas fa-paper-plane"></i>
              </button>
            </form>
          <?php else: ?>
            <div class="alert alert-info mb-0">
              <i class="fas fa-info-circle me-2"></i>
              <a href="<?= APP_URL ?>/auth.php" class="alert-link">Đăng nhập</a> để bình luận về truyện này.
            </div>
          <?php endif; ?>
        </div>
      </div>
      
      <!-- Danh sách bình luận -->
      <div class="card shadow-sm border-0 rounded-4">
        <div class="card-header bg-white border-0 rounded-top-4 pb-3">
          <h5 class="mb-0 text-primary"><i class="fas fa-comments me-2"></i>Danh sách bình luận</h5>
        </div>
        <div class="card-body">
          <?php if (!empty($comments)): ?>
            <?php foreach ($comments as $comment): ?>
              <div class="comment-item mb-4 pb-4 border-bottom">
                <div class="d-flex align-items-start gap-3">
                  <!-- Avatar -->
                  <div class="flex-shrink-0">
                    <?php 
                      $displayName = (!empty($comment['first_name']) || !empty($comment['last_name']))
                        ? trim(($comment['first_name'] ?? '') . ' ' . ($comment['last_name'] ?? ''))
                        : $comment['username'];
                      
                      // Xử lý avatar
                      $hasAvatar = !empty($comment['avatar']) && file_exists($comment['avatar']);
                    ?>
                    <?php if ($hasAvatar): ?>
                      <img src="<?= APP_URL . '/' . $comment['avatar'] ?>" alt="Avatar" class="rounded-circle" style="width:50px; height:50px; object-fit:cover; border:2px solid #e0e0e0;">
                    <?php else: ?>
                      <div class="rounded-circle d-flex align-items-center justify-content-center bg-primary text-white fw-bold" style="width:50px; height:50px; border:2px solid #e0e0e0; font-size:20px;">
                        <?= strtoupper(mb_substr($displayName, 0, 1)) ?>
                      </div>
                    <?php endif; ?>
                  </div>
                  
                  <!-- Nội dung bình luận -->
                  <div class="flex-grow-1">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                      <div>
                        <h6 class="mb-1 fw-bold"><?= htmlspecialchars($displayName) ?></h6>
                        <small class="text-muted">
                          <i class="far fa-clock me-1"></i>
                          <?= date('d/m/Y H:i', strtotime($comment['created_at'])) ?>
                        </small>
                      </div>
                      <?php 
                        // Hiển thị nút xóa cho admin hoặc chính người dùng
                        $isAdmin = !empty($_SESSION['admin_id']);
                        $isOwner = !empty($_SESSION['user_id']) && $comment['user_id'] == $_SESSION['user_id'];
                        
                        if ($isAdmin || $isOwner):
                      ?>
                        <button class="btn btn-sm btn-outline-danger delete-comment-btn" 
                                data-comment-id="<?= $comment['id'] ?>"
                                title="Xóa bình luận">
                          <i class="fas fa-trash"></i>
                        </button>
                      <?php endif; ?>
                    </div>
                    <p class="mb-0 text-dark"><?= nl2br(htmlspecialchars($comment['content'])) ?></p>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <div class="text-center py-5 text-muted">
              <i class="far fa-comment-dots fa-3x mb-3"></i>
              <p class="mb-0">Chưa có bình luận nào. Hãy là người đầu tiên bình luận!</p>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
// Xem thêm mô tả
const btn = document.getElementById('toggleDesc');
const desc = document.querySelector('.story-desc');
let expanded = false;
btn.addEventListener('click', function() {
  if (!expanded) {
    desc.style.maxHeight = 'none';
    btn.textContent = 'Thu gọn';
  } else {
    desc.style.maxHeight = '7.5em';
    btn.textContent = 'Xem thêm...';
  }
  expanded = !expanded;
});

// Xử lý nút yêu thích với AJAX
const favoriteBtn = document.getElementById('favorite-btn');
if (favoriteBtn) {
  favoriteBtn.addEventListener('click', function() {
    const storyId = this.getAttribute('data-story-id');
    const isFavorite = this.getAttribute('data-is-favorite') === '1';
    
    // Disable button temporarily
    this.disabled = true;
    this.style.opacity = '0.6';
    
    // Send AJAX request
    fetch('<?= APP_URL ?>/toggle-favorite', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded',
      },
      body: 'story_id=' + storyId
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        // Update button appearance
        if (data.is_favorite) {
          this.style.background = '#fff';
          this.style.color = '#ff5e62';
          this.style.border = '2px solid #ff5e62';
          this.textContent = 'Đã yêu thích';
          this.setAttribute('data-is-favorite', '1');
        } else {
          this.style.background = '#ff5e62';
          this.style.color = '#fff';
          this.style.border = '2px solid transparent';
          this.textContent = 'Yêu thích';
          this.setAttribute('data-is-favorite', '0');
        }
      }
    })
    .catch(error => {
      console.error('Error:', error);
    })
    .finally(() => {
      // Re-enable button
      this.disabled = false;
      this.style.opacity = '1';
    });
  });
}

// Xử lý xóa bình luận
document.querySelectorAll('.delete-comment-btn').forEach(btn => {
  btn.addEventListener('click', function(e) {
    e.preventDefault();
    
    if (!confirm('Bạn có chắc chắn muốn xóa bình luận này?')) {
      return;
    }
    
    const commentId = this.getAttribute('data-comment-id');
    const commentItem = this.closest('.comment-item');
    
    // Disable button
    this.disabled = true;
    this.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
    
    // Send AJAX request
    fetch('<?= APP_URL ?>/binh-luan/xoa/' + commentId, {
      method: 'GET',
      headers: {
        'X-Requested-With': 'XMLHttpRequest'
      }
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        // Fade out và xóa phần tử
        commentItem.style.transition = 'opacity 0.3s';
        commentItem.style.opacity = '0';
        setTimeout(() => {
          commentItem.remove();
          
          // Kiểm tra nếu không còn bình luận nào thì hiển thị thông báo
          const commentsContainer = document.querySelector('.card-body');
          const comments = commentsContainer.querySelectorAll('.comment-item');
          if (comments.length === 0) {
            commentsContainer.innerHTML = `
              <div class="text-center py-5 text-muted">
                <i class="far fa-comment-dots fa-3x mb-3"></i>
                <p class="mb-0">Chưa có bình luận nào. Hãy là người đầu tiên bình luận!</p>
              </div>
            `;
          }
        }, 300);
      } else {
        alert(data.message || 'Có lỗi xảy ra khi xóa bình luận');
        this.disabled = false;
        this.innerHTML = '<i class="fas fa-trash"></i>';
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert('Có lỗi xảy ra khi xóa bình luận');
      this.disabled = false;
      this.innerHTML = '<i class="fas fa-trash"></i>';
    });
  });
});
</script> 