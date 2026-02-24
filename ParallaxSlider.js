import React, { useState, useEffect, useCallback, useRef } from 'react';
import './ParallaxSlider.css';

const ParallaxSlider = ({ slides, autoPlayInterval = 5000 }) => {
  const [currentIndex, setCurrentIndex] = useState(0);
  const [direction, setDirection] = useState('next');
  const [isAnimating, setIsAnimating] = useState(false);
  const [isPaused, setIsPaused] = useState(false);
  const timeoutRef = useRef(null);

  const slidesData = slides || [
    {
      bg: 'https://static.prod-images.emergentagent.com/jobs/8fc42dba-fd3f-4839-a105-7e6275cdcfa2/images/f37493d35430755d0e5c632d2cc3315da9e8256ad53b600d9bc9b5cf67d5d50f.png',
      character: 'https://static.prod-images.emergentagent.com/jobs/8fc42dba-fd3f-4839-a105-7e6275cdcfa2/images/8f1959511ea9b4fe456889408f49f3d1bd516a2740cc39c2c0236ef00873a13b.png',
      title: 'Huyền Thoại Chiến Binh',
      description: 'Cuộc chiến định mệnh của vương triều cổ đại',
      rating: '9.2',
      year: '2026',
      tags: ['Hành Động', 'Lịch Sử', 'Phiêu Lưu'],
      link: '#'
    },
    {
      bg: 'https://static.prod-images.emergentagent.com/jobs/8fc42dba-fd3f-4839-a105-7e6275cdcfa2/images/cc5cbfc1c36e53b7adcc6aa49a8959bd5d9fa0475d0c862ce93f963717c5c3c4.png',
      character: 'https://static.prod-images.emergentagent.com/jobs/8fc42dba-fd3f-4839-a105-7e6275cdcfa2/images/5867ea69f4450bcbd6f8231c5e6792bde583ecb84c3901d15d70131ea1bf1de5.png',
      title: 'Pháp Sư Huyền Bí',
      description: 'Hành trình tìm kiếm ma pháp thất truyền',
      rating: '8.9',
      year: '2026',
      tags: ['Fantasy', 'Ma Thuật', 'Phiêu Lưu'],
      link: '#'
    },
    {
      bg: 'https://static.prod-images.emergentagent.com/jobs/8fc42dba-fd3f-4839-a105-7e6275cdcfa2/images/05aeee4e7173e8f04ddee29fa939229d61c06c39ace959e056231d716e6d5e9c.png',
      character: 'https://static.prod-images.emergentagent.com/jobs/8fc42dba-fd3f-4839-a105-7e6275cdcfa2/images/980c222059f75623dad8ab831e90e96d9f48206cede323075b8a6242efd0a6ae.png',
      title: 'Samurai Huyền Thoại',
      description: 'Danh dự của một chiến binh samurai cuối cùng',
      rating: '9.5',
      year: '2026',
      tags: ['Samurai', 'Hành Động', 'Drama'],
      link: '#'
    },
    {
      bg: 'https://static.prod-images.emergentagent.com/jobs/8fc42dba-fd3f-4839-a105-7e6275cdcfa2/images/9b2e971aa992ee85abe406d1cf31fb520575190471b961bc5e9a4e36e237ef88.png',
      character: 'https://static.prod-images.emergentagent.com/jobs/8fc42dba-fd3f-4839-a105-7e6275cdcfa2/images/9e6f90352a6ca81bb4c7a0d2105388f3322fba4a2852d263c2b57f6d2046f074.png',
      title: 'Cyberpunk 2086',
      description: 'Tương lai đen tối của nhân loại',
      rating: '9.0',
      year: '2026',
      tags: ['Sci-Fi', 'Cyberpunk', 'Thriller'],
      link: '#'
    }
  ];

  const goToNext = useCallback(() => {
    if (isAnimating) return;
    setDirection('next');
    setIsAnimating(true);
    setCurrentIndex((prev) => (prev + 1) % slidesData.length);
    setTimeout(() => setIsAnimating(false), 800);
  }, [isAnimating, slidesData.length]);

  const goToPrev = useCallback(() => {
    if (isAnimating) return;
    setDirection('prev');
    setIsAnimating(true);
    setCurrentIndex((prev) => (prev - 1 + slidesData.length) % slidesData.length);
    setTimeout(() => setIsAnimating(false), 800);
  }, [isAnimating, slidesData.length]);

  const goToSlide = useCallback((index) => {
    if (isAnimating || index === currentIndex) return;
    setDirection(index > currentIndex ? 'next' : 'prev');
    setIsAnimating(true);
    setCurrentIndex(index);
    setTimeout(() => setIsAnimating(false), 800);
  }, [isAnimating, currentIndex]);

  useEffect(() => {
    if (isPaused) return;
    
    timeoutRef.current = setTimeout(() => {
      goToNext();
    }, autoPlayInterval);

    return () => {
      if (timeoutRef.current) {
        clearTimeout(timeoutRef.current);
      }
    };
  }, [currentIndex, isPaused, autoPlayInterval, goToNext]);

  const handleMouseEnter = () => setIsPaused(true);
  const handleMouseLeave = () => setIsPaused(false);

  const currentSlide = slidesData[currentIndex];
  const prevIndex = (currentIndex - 1 + slidesData.length) % slidesData.length;
  const nextIndex = (currentIndex + 1) % slidesData.length;

  return (
    <div 
      className="parallax-slider"
      onMouseEnter={handleMouseEnter}
      onMouseLeave={handleMouseLeave}
      data-testid="parallax-slider"
    >
      {/* Layer 1: Background Images */}
      <div className="parallax-bg-container">
        {[prevIndex, currentIndex, nextIndex].map((idx) => (
          <div
            key={idx}
            className={`parallax-bg ${
              idx === currentIndex ? 'active' : ''
            }`}
            style={{ backgroundImage: `url(${slidesData[idx].bg})` }}
          />
        ))}
      </div>

      {/* Layer 2: Text Content */}
      <div className={`parallax-content ${isAnimating ? 'animating' : ''}`}>
        <div className="content-wrapper">
          <div className="content-badges">
            <span className="badge-primary" data-testid="slide-rating">★ {currentSlide.rating}</span>
            <span className="badge-secondary">{currentSlide.year}</span>
          </div>
          
          <h1 className="content-title" data-testid="slide-title">
            {currentSlide.title}
          </h1>
          
          <p className="content-description" data-testid="slide-description">
            {currentSlide.description}
          </p>
          
          <div className="content-tags">
            {currentSlide.tags.map((tag, i) => (
              <span key={i} className="tag">{tag}</span>
            ))}
          </div>
          
          <div className="content-buttons">
            <button 
              className="btn-primary"
              onClick={() => window.open(currentSlide.link, '_blank')}
              data-testid="btn-play"
            >
              <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                <path d="M8 5v14l11-7z"/>
              </svg>
              Xem Ngay
            </button>
            <button 
              className="btn-secondary"
              onClick={() => window.open(currentSlide.link, '_blank')}
              data-testid="btn-info"
            >
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2">
                <circle cx="12" cy="12" r="10"/>
                <line x1="12" y1="16" x2="12" y2="12"/>
                <line x1="12" y1="8" x2="12.01" y2="8"/>
              </svg>
              Thông Tin
            </button>
          </div>
        </div>
      </div>

      {/* Layer 3: Character Images */}
      <div className="parallax-character-container">
        {[prevIndex, currentIndex, nextIndex].map((idx) => {
          const isActive = idx === currentIndex;
          const isExiting = isAnimating && idx === (direction === 'next' ? prevIndex : nextIndex);
          const isEntering = isAnimating && idx === (direction === 'next' ? nextIndex : prevIndex) && !isActive;
          
          return (
            <div
              key={`char-${idx}`}
              className={`parallax-character ${
                isActive ? 'active' : ''
              } ${isExiting ? 'exiting' : ''} ${
                isEntering ? 'entering' : ''
              } ${direction}`}
            >
              <img 
                src={slidesData[idx].character} 
                alt={slidesData[idx].title}
                loading="lazy"
              />
            </div>
          );
        })}
      </div>

      {/* Navigation Arrows */}
      <button 
        className="nav-arrow nav-prev"
        onClick={goToPrev}
        disabled={isAnimating}
        aria-label="Previous slide"
        data-testid="btn-prev"
      >
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2">
          <polyline points="15 18 9 12 15 6"/>
        </svg>
      </button>
      
      <button 
        className="nav-arrow nav-next"
        onClick={goToNext}
        disabled={isAnimating}
        aria-label="Next slide"
        data-testid="btn-next"
      >
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2">
          <polyline points="9 18 15 12 9 6"/>
        </svg>
      </button>

      {/* Pagination Dots */}
      <div className="pagination-dots" data-testid="pagination-dots">
        {slidesData.map((_, idx) => (
          <button
            key={idx}
            className={`dot ${idx === currentIndex ? 'active' : ''}`}
            onClick={() => goToSlide(idx)}
            disabled={isAnimating}
            aria-label={`Go to slide ${idx + 1}`}
            data-testid={`dot-${idx}`}
          />
        ))}
      </div>
    </div>
  );
};

export default ParallaxSlider;

