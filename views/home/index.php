<!-- Hero Parallax Slider (from 1.jv + 2.css) -->
<section class="hero-section">
    <div class="hero-slider" id="heroSlider">
        <?php foreach ($featuredStories as $index => $story): ?>
            <?php
                $thumbnail = !empty($story['thumbnail']) ? APP_URL . $story['thumbnail'] : APP_URL . '/assets/images/default-cover.jpg';
                $statusText = [
                    'ongoing' => 'Đang ra',
                    'completed' => 'Full',
                    'hiatus' => 'Tạm ngưng'
                ];
                $statusLabel = $statusText[$story['status']] ?? 'Đang ra';
                $shortDescription = !empty($story['description'])
                    ? mb_strimwidth(strip_tags($story['description']), 0, 170, '...', 'UTF-8')
                    : 'Đọc ngay truyện ' . $story['title'] . ' với nội dung hấp dẫn trên Truyen.net.';
                $categories = $this->db->fetchAll(
                    "SELECT c.id, c.name FROM categories c 
                     JOIN story_category sc ON c.id = sc.category_id 
                     WHERE sc.story_id = ?",
                    [$story['id']]
                );
                // Biến char_url: nếu chưa có cột/ảnh nhân vật riêng, mặc định dùng lại thumbnail.
                $char_url = !empty($story['character_image'] ?? null)
                    ? APP_URL . $story['character_image']
                    : $thumbnail;
            ?>
            <div class="hero-slide <?= $index === 0 ? 'active' : '' ?>" data-index="<?= $index ?>">
                <div class="hero-slide-bg" style="background-image: url('<?= $thumbnail ?>');"></div>
                <div class="hero-slide-content">
                    <div class="hero-slide-inner">
                        <div class="hero-badges">
                            <span class="hero-badge-primary">
                                ★ <?= number_format($story['views']) ?> lượt xem
                            </span>
                            <span class="hero-badge-secondary">
                                <?= $statusLabel ?>
                            </span>
                        </div>
                        <h1 class="hero-title">
                            <?= htmlspecialchars($story['title']) ?>
                        </h1>
                        <p class="hero-description">
                            <?= htmlspecialchars($shortDescription) ?>
                        </p>
                        <div class="hero-tags">
                            <?php $shown = 0; ?>
                            <?php foreach ($categories as $category): ?>
                                <?php if ($shown >= 3) break; ?>
                                <a href="<?= APP_URL ?>/the-loai/<?= $category['id'] ?>" class="hero-tag">
                                    <?= htmlspecialchars($category['name']) ?>
                                </a>
                                <?php $shown++; ?>
                            <?php endforeach; ?>
                        </div>
                        <div class="hero-buttons">
                            <a href="<?= APP_URL ?>/truyen/<?= $story['id'] ?>" class="hero-btn hero-btn-primary">
                                <i class="fas fa-book-open me-2"></i>Đọc ngay
                            </a>
                            <a href="<?= APP_URL ?>/truyen/<?= $story['id'] ?>/chuong/moi-nhat" class="hero-btn hero-btn-secondary">
                                <i class="fas fa-play me-2"></i>Chương mới nhất
                            </a>
                        </div>
                    </div>
                </div>
                <!-- Layer 3: Nhân vật PNG (char-img) trên cùng, tách khỏi nền -->
                <div class="hero-character <?= $index === 0 ? 'active' : '' ?>" data-index="<?= $index ?>">
                    <img class="char-img" src="<?= $char_url ?>" alt="<?= htmlspecialchars($story['title']) ?>">
                </div>
            </div>
        <?php endforeach; ?>

        <?php if (!empty($featuredStories)): ?>
            <button class="hero-nav hero-prev" type="button" aria-label="Truyện trước">
                <i class="fas fa-chevron-left"></i>
            </button>
            <button class="hero-nav hero-next" type="button" aria-label="Truyện tiếp theo">
                <i class="fas fa-chevron-right"></i>
            </button>
            <div class="hero-dots">
                <?php foreach ($featuredStories as $index => $story): ?>
                    <button
                        type="button"
                        class="hero-dot <?= $index === 0 ? 'active' : '' ?>"
                        data-index="<?= $index ?>"
                        aria-label="Chuyển đến truyện <?= $index + 1 ?>"
                    ></button>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Suggested Stories Section -->
<section class="py-5">
    <div class="container">
        <div class="section-header d-flex justify-content-between align-items-center">
            <div>
                <h2 class="mb-0">Truyện đề xuất</h2>
            </div>
            <a href="<?= APP_URL ?>/truyen-de-xuat" class="btn btn-outline-primary">
                <i class="fas fa-list me-1"></i>Xem tất cả
            </a>
        </div>
        <div class="position-relative">
            <button class="scroll-btn scroll-left btn btn-light position-absolute top-50 start-0 translate-middle-y shadow" style="z-index:2;" title="Trượt sang trái"><i class="fas fa-chevron-left"></i></button>
            <div class="suggested-scroll row flex-nowrap overflow-auto pb-2" style="scroll-behavior:smooth;">
                <?php foreach ($suggestedStories as $story): ?>
                <div class="col-lg-3 col-md-3 col-sm-4 col-6 mb-4" style="min-width:227px;max-width:227px;">
                    <div class="story-card">
                        <?php if ($story['thumbnail']): ?>
                            <a href="<?= APP_URL ?>/truyen/<?= $story['id'] ?>">
                                <img src="<?= APP_URL . $story['thumbnail'] ?>" 
                                     class="card-img-top" 
                                     alt="<?= htmlspecialchars($story['title']) ?>">
                            </a>
                        <?php else: ?>
                            <a href="<?= APP_URL ?>/truyen/<?= $story['id'] ?>">
                                <div class="card-img-top bg-light d-flex align-items-center justify-content-center">
                                    <i class="fas fa-image fa-3x text-muted"></i>
                                </div>
                            </a>
                        <?php endif; ?>
                        <div class="card-body d-flex flex-column justify-content-between" style="flex:1 1 auto;">
                            <h5 class="card-title mb-1" style="margin-bottom:0.1em !important;">
                                <?= htmlspecialchars($story['title']) ?>
                            </h5>
                            <p class="author" style="margin-bottom:0.12rem;margin-top:0;font-size:0.85em;">
                                <i class="fas fa-user me-1"></i><?= htmlspecialchars($story['author']) ?>
                            </p>
                            <div class="category-pills mb-2" style="gap:0.25em;">
                                <?php
                                $categories = $this->db->fetchAll(
                                    "SELECT c.id, c.name FROM categories c 
                                     JOIN story_category sc ON c.id = sc.category_id 
                                     WHERE sc.story_id = ?",
                                    [$story['id']]
                                );
                                $maxCategories = 2;
                                $catCount = count($categories);
                                $displayed = 0;
                                foreach ($categories as $category):
                                    if ($displayed >= $maxCategories) break;
                                ?>
                                <a href="<?= APP_URL ?>/the-loai/<?= $category['id'] ?>" class="category-pill" style="font-size:0.8em;padding:0.08em 0.38em;border-radius:6px;min-width:unset;display:inline-block;">
                                    <?= htmlspecialchars($category['name']) ?>
                                </a>
                                <?php $displayed++; endforeach; ?>
                                <?php if ($catCount > $maxCategories): ?>
                                <span class="category-pill" style="font-size:0.8em;padding:0.08em 0.38em;border-radius:6px;min-width:unset;display:inline-block;background:#eee;color:#888;">...</span>
                                <?php endif; ?>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="read-btn-wrapper">
                                    <a href="<?= APP_URL ?>/truyen/<?= $story['id'] ?>" class="btn btn-outline-primary btn-sm mt-auto w-100" style="margin-top:auto;">
                                        <i class="fas fa-book-open me-1"></i>Đọc
                                    </a>
                                </div>
                                <small class="text-muted">
                                    <i class="fas fa-eye me-1"></i><?= number_format($story['views']) ?>
                                </small>
                            </div>
                        </div>
                        <div class="status-badge status-<?= $story['status'] ?>">
                            <?php
                            $statusText = [
                                'ongoing' => 'Đang ra',
                                'completed' => 'Full',
                                'hiatus' => 'Tạm ngưng'
                            ];
                            echo $statusText[$story['status']] ?? 'Đang ra';
                            ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <button class="scroll-btn scroll-right btn btn-light position-absolute top-50 end-0 translate-middle-y shadow" style="z-index:2;" title="Trượt sang phải"><i class="fas fa-chevron-right"></i></button>
        </div>
    </div>
</section>

<!-- Latest Stories Section -->
<section class="py-5">
    <div class="container">
        <div class="section-header">
            <h2>Truyện mới cập nhật</h2>
        </div>
        <div class="row">
            <?php foreach ($latestStories as $story): ?>
            <div class="col-lg-2 col-md-3 col-sm-4 col-6 mb-4">
                <div class="story-card">
                    <?php if ($story['thumbnail']): ?>
                        <a href="<?= APP_URL ?>/truyen/<?= $story['id'] ?>">
                            <img src="<?= APP_URL . $story['thumbnail'] ?>" 
                                 class="card-img-top" 
                                 alt="<?= htmlspecialchars($story['title']) ?>">
                        </a>
                    <?php else: ?>
                        <a href="<?= APP_URL ?>/truyen/<?= $story['id'] ?>">
                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center">
                                <i class="fas fa-image fa-3x text-muted"></i>
                            </div>
                        </a>
                    <?php endif; ?>
                    <div class="card-body">
                        <div class="info-group">
                            <h5 class="card-title mb-1" style="margin-bottom:0.2em !important;">
                                <?= htmlspecialchars($story['title']) ?>
                            </h5>
                            <p class="author" style="margin-bottom:0.25rem;margin-top:0;">
                                <i class="fas fa-user me-1"></i><?= htmlspecialchars($story['author']) ?>
                            </p>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="read-btn-wrapper">
                                <a href="<?= APP_URL ?>/truyen/<?= $story['id'] ?>" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-book-open me-1"></i>Đọc
                                </a>
                            </div>
                            <small class="text-muted">
                                <i class="fas fa-eye me-1"></i><?= number_format($story['views']) ?>
                            </small>
                        </div>
                    </div>
                    <div class="status-badge status-<?= $story['status'] ?>">
                        <?php
                        $statusText = [
                            'ongoing' => 'Đang ra',
                            'completed' => 'Full',
                            'hiatus' => 'Tạm ngưng'
                        ];
                        echo $statusText[$story['status']] ?? 'Đang ra';
                        ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-4">
            <a href="<?= APP_URL ?>/truyen" class="btn btn-primary btn-lg">
                <i class="fas fa-list me-2"></i>Xem thêm
            </a>
        </div>
    </div>
</section>

<style>
/* Giữ lại style cho suggested & latest stories */
.suggested-slider {
    margin-top: 1.5rem;
}
.suggested-card {
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 4px 16px rgba(102,126,234,0.10);
    overflow: hidden;
    display: flex;
    flex-direction: column;
    align-items: center;
    height: 100%;
    min-height: 320px;
    transition: box-shadow 0.2s;
}
.suggested-card:hover {
    box-shadow: 0 8px 32px rgba(102,126,234,0.18);
}
.suggested-thumb {
    width: 100%;
    aspect-ratio: 3/4;
    background: #f8f9fa;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}
.suggested-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 16px 16px 0 0;
    transition: transform 0.3s;
}
.suggested-card:hover .suggested-thumb img {
    transform: scale(1.04);
}
.suggested-title {
    font-weight: 600;
    font-size: 1.1rem;
    color: #222;
    text-align: center;
    margin: 1rem 0 0.5rem 0;
    padding: 0 10px;
    line-height: 1.3;
    min-height: 2.6em;
    max-height: 2.6em;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    text-overflow: ellipsis;
}
.suggested-swiper .swiper-slide {
    height: 100%;
    display: flex;
    align-items: stretch;
}
.suggested-swiper {
    padding-bottom: 32px;
}
.suggested-swiper .swiper-button-prev,
.suggested-swiper .swiper-button-next {
    color: #3b5bdb;
    background: #fff;
    border-radius: 50%;
    box-shadow: 0 2px 8px rgba(102,126,234,0.10);
    width: 38px;
    height: 38px;
    top: 40%;
    transition: background 0.2s;
}
.suggested-swiper .swiper-button-prev:hover,
.suggested-swiper .swiper-button-next:hover {
    background: #e9ecef;
}
.suggested-swiper .swiper-button-prev:after,
.suggested-swiper .swiper-button-next:after {
    font-size: 1.3rem;
}
.suggested-swiper .swiper-wrapper {
    gap: 20px;
}
.suggested-scroll {
    scrollbar-width: none; /* Firefox */
    -ms-overflow-style: none; /* IE 10+ */
}
.suggested-scroll::-webkit-scrollbar {
    display: none; /* Chrome, Safari, Opera */
}
.suggested-scroll .card-body {
    padding-top: 10px;
    padding-bottom: 10px;
}
.suggested-scroll .card-title {
    margin-bottom: 2px !important;
    margin-top: 0 !important;
}
.suggested-scroll .author {
    margin-bottom: 2px !important;
    margin-top: 0 !important;
    padding-top: 0 !important;
    line-height: 1.1;
}
.suggested-scroll .category-pills {
    margin-bottom: 4px !important;
    margin-top: 0 !important;
}
</style>
<script>
// Hero slider logic (vanilla JS)
document.addEventListener('DOMContentLoaded', function() {
    const heroSlider = document.getElementById('heroSlider');
    if (heroSlider) {
        const slides = Array.from(heroSlider.querySelectorAll('.hero-slide'));
        const dots = Array.from(heroSlider.querySelectorAll('.hero-dot'));
        const characters = Array.from(heroSlider.querySelectorAll('.hero-character'));
        const prevBtn = heroSlider.querySelector('.hero-prev');
        const nextBtn = heroSlider.querySelector('.hero-next');
        let currentIndex = 0;
        let timerId = null;

        // Điều khiển Layer 3 (nhân vật): trượt từ phải/trái -> qua giữa -> ra khỏi khung
        function updateCharacters(oldIndex, newIndex, direction) {
            if (!characters.length) return;
            const total = characters.length;
            const safeOld = ((oldIndex % total) + total) % total;
            const safeNew = ((newIndex % total) + total) % total;

            characters.forEach((char, i) => {
                char.classList.remove('enter-right', 'enter-left', 'exit-left', 'exit-right');
            });

            // Nhân vật cũ: exit theo hướng
            if (oldIndex >= 0 && oldIndex !== newIndex && characters[safeOld]) {
                if (direction === 'prev') {
                    characters[safeOld].classList.add('exit-right');
                } else {
                    characters[safeOld].classList.add('exit-left');
                }
            }

            // Nhân vật mới: enter theo hướng
            const nextChar = characters[safeNew];
            if (nextChar) {
                const enterClass = direction === 'prev' ? 'enter-left' : 'enter-right';
                requestAnimationFrame(() => {
                    nextChar.classList.add(enterClass);
                });
            }
        }

        function showSlide(index, direction) {
            if (!slides.length) return;
            const total = slides.length;
            const oldIndex = currentIndex;
            const newIndex = (index + total) % total;

            // Lần đầu F5: ép nhân vật slide đầu tiên chạy vào
            if (oldIndex === 0 && newIndex === 0 && characters[0] &&
                !characters[0].classList.contains('enter-right') &&
                !characters[0].classList.contains('enter-left')) {
                updateCharacters(-1, 0, direction || 'next');
            } else if (oldIndex !== newIndex) {
                updateCharacters(oldIndex, newIndex, direction || 'next');
            }

            currentIndex = newIndex;

            slides.forEach((slide, i) => {
                slide.classList.toggle('active', i === currentIndex);
            });
            dots.forEach((dot, i) => {
                dot.classList.toggle('active', i === currentIndex);
            });
        }

        function nextSlide() {
            showSlide(currentIndex + 1, 'next');
        }

        function prevSlide() {
            showSlide(currentIndex - 1, 'prev');
        }

        function startAuto() {
            stopAuto();
            if (slides.length > 1) {
                timerId = setInterval(nextSlide, 5000);
            }
        }

        function stopAuto() {
            if (timerId) {
                clearInterval(timerId);
                timerId = null;
            }
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', function() {
                nextSlide();
                startAuto();
            });
        }

        if (prevBtn) {
            prevBtn.addEventListener('click', function() {
                prevSlide();
                startAuto();
            });
        }

        dots.forEach(dot => {
            dot.addEventListener('click', function() {
                const index = parseInt(this.getAttribute('data-index'), 10) || 0;
                const direction = index < currentIndex ? 'prev' : 'next';
                showSlide(index, direction);
                startAuto();
            });
        });

        heroSlider.addEventListener('mouseenter', stopAuto);
        heroSlider.addEventListener('mouseleave', startAuto);

        // Khởi tạo: chỉ cần show slide 0 với nhân vật F5 fix
        showSlide(0, 'next');
        startAuto();
    }

    // Add fade-in animation to story cards
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('fade-in-up');
            }
        });
    }, observerOptions);

    document.querySelectorAll('.story-card').forEach(card => {
        observer.observe(card);
    });

    // Nút cuộn ngang cho suggested-scroll
    const scrollRow = document.querySelector('.suggested-scroll');
    const btnLeft = document.querySelector('.scroll-left');
    const btnRight = document.querySelector('.scroll-right');
    if (scrollRow && btnLeft && btnRight) {
        btnLeft.onclick = () => {
            const card = scrollRow.querySelector('.col-lg-3');
            const cards = scrollRow.querySelectorAll('.col-lg-3');
            if (!card) return;
            let scrollAmount = card.offsetWidth;
            if (cards.length > 1) {
                const gap = cards[1].offsetLeft - cards[0].offsetLeft - cards[0].offsetWidth;
                scrollAmount += gap;
            }
            if (scrollRow.scrollLeft <= 0) {
                scrollRow.scrollTo({left: scrollRow.scrollWidth - scrollRow.clientWidth, behavior: 'smooth'});
            } else {
                scrollRow.scrollBy({left: -scrollAmount, behavior: 'smooth'});
            }
        };
        btnRight.onclick = () => {
            const card = scrollRow.querySelector('.col-lg-3');
            const cards = scrollRow.querySelectorAll('.col-lg-3');
            if (!card) return;
            let scrollAmount = card.offsetWidth;
            if (cards.length > 1) {
                const gap = cards[1].offsetLeft - cards[0].offsetLeft - cards[0].offsetWidth;
                scrollAmount += gap;
            }
            if (scrollRow.scrollLeft >= scrollRow.scrollWidth - scrollRow.clientWidth - 2) {
                scrollRow.scrollTo({left: 0, behavior: 'smooth'});
            } else {
                scrollRow.scrollBy({left: scrollAmount, behavior: 'smooth'});
            }
        };
    }
});
</script>