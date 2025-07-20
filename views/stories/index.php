<?php /** @var array $stories */ ?>
<div class="container mt-4" style="padding-top:2.5rem;">
    <h2 class="mb-4" style="font-size:1.7rem;font-weight:700;color:#222;">
        <?php if (!empty($categoryName)): ?>
            Truyện <?= htmlspecialchars($categoryName) ?>
        <?php else: ?>
            <?= htmlspecialchars($title) ?>
        <?php endif; ?>
    </h2>
    <div class="row">
        <?php if (!empty($stories)): ?>
            <?php foreach ($stories as $story): ?>
                <div class="col-lg-2 col-md-3 col-sm-4 col-6 mb-4">
                    <div class="card h-100 d-flex flex-column align-items-stretch">
                        <?php if (!empty($story['thumbnail'])): ?>
                            <img src="<?= APP_URL . $story['thumbnail']; ?>" class="card-img-top mx-auto d-block story-cover-img" alt="<?= htmlspecialchars($story['title']); ?>">
                        <?php elseif (!empty($story['cover_image'])): ?>
                            <img src="<?= APP_URL ?>/assets/images/covers/<?= $story['cover_image']; ?>" class="card-img-top mx-auto d-block story-cover-img" alt="<?= htmlspecialchars($story['title']); ?>">
                        <?php endif; ?>
                        <div class="card-body d-flex flex-column align-items-stretch justify-content-between" style="flex:1 1 auto;">
                            <div class="w-100 text-start mb-2">
                                <h5 class="card-title mb-1" style="line-height:1.2;overflow:hidden;margin-bottom:0.3em !important;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;white-space:normal;">
                                    <?= htmlspecialchars($story['title']); ?>
                                </h5>
                                <?php if (!empty($story['categories'])): ?>
                                <div class="genre-list">
                                    <?php foreach ($story['categories'] as $category): ?>
                                        <span class="category-pill"><?= htmlspecialchars($category['name']) ?></span>
                                    <?php endforeach; ?>
                                </div>
                                <?php endif; ?>
                                <?php if (!empty($story['latest_chapter_id']) && !empty($story['latest_chapter_number'])): ?>
                                    <a href="<?= APP_URL ?>/truyen/<?= $story['id']; ?>/chuong/<?= $story['latest_chapter_id']; ?>" class="chapter-link-custom" style="text-decoration:none;">
                                        Chapter <?= (int)$story['latest_chapter_number'] ?>
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted chapter-link-custom">Chapter 0</span>
                                <?php endif; ?>
                            </div>
                            <a href="<?= APP_URL ?>/truyen/<?= $story['id']; ?>" class="btn btn-primary mt-auto w-100">Đọc</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <p class="text-center">Chưa có truyện nào.</p>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php if (!empty($totalPages) && $totalPages > 1): ?>
<nav aria-label="Page navigation">
    <ul class="pagination justify-content-center custom-pagination">
        <li class="page-item<?= ($currentPage == 1) ? ' disabled' : '' ?>">
            <a class="page-link" href="?page=1" tabindex="-1">&laquo;</a>
        </li>
        <li class="page-item<?= ($currentPage == 1) ? ' disabled' : '' ?>">
            <a class="page-link" href="?page=<?= max(1, $currentPage-1) ?>">&lsaquo;</a>
        </li>
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <li class="page-item<?= ($i == $currentPage) ? ' active' : '' ?>">
                <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
            </li>
        <?php endfor; ?>
        <li class="page-item<?= ($currentPage == $totalPages) ? ' disabled' : '' ?>">
            <a class="page-link" href="?page=<?= min($totalPages, $currentPage+1) ?>">&rsaquo;</a>
        </li>
        <li class="page-item<?= ($currentPage == $totalPages) ? ' disabled' : '' ?>">
            <a class="page-link" href="?page=<?= $totalPages ?>">&raquo;</a>
        </li>
    </ul>
</nav>
<style>
.custom-pagination .page-link {
    border-radius: 50% !important;
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 4px;
    font-size: 1.25rem;
    background: #fff;
    color: #222;
    border: 1px solid #eee;
    transition: background 0.2s, color 0.2s;
}
.custom-pagination .page-item.active .page-link {
    background: #ff9800;
    color: #fff;
    border: 1px solid #ff9800;
}
.custom-pagination .page-link:focus {
    box-shadow: none;
}
.custom-pagination .page-item.disabled .page-link {
    opacity: 0.5;
    pointer-events: none;
}
</style>
<?php endif; ?> 