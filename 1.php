<?php
Action: file_editor view /app/frontend/src/components/ParallaxSlider.js
Observation: /app/frontend/src/components/ParallaxSlider.js:
1|import React, { useState, useEffect, useCallback, useRef } from 'react';
2|import './ParallaxSlider.css';
3|
4|const ParallaxSlider = ({ slides, autoPlayInterval = 5000 }) => {
5|  const [currentIndex, setCurrentIndex] = useState(0);
6|  const [direction, setDirection] = useState('next');
7|  const [isAnimating, setIsAnimating] = useState(false);
8|  const [isPaused, setIsPaused] = useState(false);
9|  const timeoutRef = useRef(null);
10|
11|  const slidesData = slides || [
12|    {
13|      bg: 'https://static.prod-images.emergentagent.com/jobs/8fc42dba-fd3f-4839-a105-7e6275cdcfa2/images/f37493d35430755d0e5c632d2cc3315da9e8256ad53b600d9bc9b5cf67d5d50f.png',
14|      character: 'https://static.prod-images.emergentagent.com/jobs/8fc42dba-fd3f-4839-a105-7e6275cdcfa2/images/8f1959511ea9b4fe456889408f49f3d1bd516a2740cc39c2c0236ef00873a13b.png',
15|      title: 'Huyền Thoại Chiến Binh',
16|      description: 'Cuộc chiến định mệnh của vương triều cổ đại',
17|      rating: '9.2',
18|      year: '2026',
19|      tags: ['Hành Động', 'Lịch Sử', 'Phiêu Lưu'],
20|      link: '#'
21|    },
22|    {
23|      bg: 'https://static.prod-images.emergentagent.com/jobs/8fc42dba-fd3f-4839-a105-7e6275cdcfa2/images/cc5cbfc1c36e53b7adcc6aa49a8959bd5d9fa0475d0c862ce93f963717c5c3c4.png',
24|      character: 'https://static.prod-images.emergentagent.com/jobs/8fc42dba-fd3f-4839-a105-7e6275cdcfa2/images/5867ea69f4450bcbd6f8231c5e6792bde583ecb84c3901d15d70131ea1bf1de5.png',
25|      title: 'Pháp Sư Huyền Bí',
26|      description: 'Hành trình tìm kiếm ma pháp thất truyền',
27|      rating: '8.9',
28|      year: '2026',
29|      tags: ['Fantasy', 'Ma Thuật', 'Phiêu Lưu'],
30|      link: '#'
31|    },
32|    {
33|      bg: 'https://static.prod-images.emergentagent.com/jobs/8fc42dba-fd3f-4839-a105-7e6275cdcfa2/images/05aeee4e7173e8f04ddee29fa939229d61c06c39ace959e056231d716e6d5e9c.png',
34|      character: 'https://static.prod-images.emergentagent.com/jobs/8fc42dba-fd3f-4839-a105-7e6275cdcfa2/images/980c222059f75623dad8ab831e90e96d9f48206cede323075b8a6242efd0a6ae.png',
35|      title: 'Samurai Huyền Thoại',
36|      description: 'Danh dự của một chiến binh samurai cuối cùng',
37|      rating: '9.5',
38|      year: '2026',
39|      tags: ['Samurai', 'Hành Động', 'Drama'],
40|      link: '#'
41|    },
42|    {
43|      bg: 'https://static.prod-images.emergentagent.com/jobs/8fc42dba-fd3f-4839-a105-7e6275cdcfa2/images/9b2e971aa992ee85abe406d1cf31fb520575190471b961bc5e9a4e36e237ef88.png',
44|      character: 'https://static.prod-images.emergentagent.com/jobs/8fc42dba-fd3f-4839-a105-7e6275cdcfa2/images/9e6f90352a6ca81bb4c7a0d2105388f3322fba4a2852d263c2b57f6d2046f074.png',
45|      title: 'Cyberpunk 2086',
46|      description: 'Tương lai đen tối của nhân loại',
47|      rating: '9.0',
48|      year: '2026',
49|      tags: ['Sci-Fi', 'Cyberpunk', 'Thriller'],
50|      link: '#'
51|    }
52|  ];
53|
54|  const goToNext = useCallback(() => {
55|    if (isAnimating) return;
56|    setDirection('next');
57|    setIsAnimating(true);
58|    setCurrentIndex((prev) => (prev + 1) % slidesData.length);
59|    setTimeout(() => setIsAnimating(false), 800);
60|  }, [isAnimating, slidesData.length]);
61|
62|  const goToPrev = useCallback(() => {
63|    if (isAnimating) return;
64|    setDirection('prev');
65|    setIsAnimating(true);
66|    setCurrentIndex((prev) => (prev - 1 + slidesData.length) % slidesData.length);
67|    setTimeout(() => setIsAnimating(false), 800);
68|  }, [isAnimating, slidesData.length]);
69|
70|  const goToSlide = useCallback((index) => {
71|    if (isAnimating || index === currentIndex) return;
72|    setDirection(index > currentIndex ? 'next' : 'prev');
73|    setIsAnimating(true);
74|    setCurrentIndex(index);
75|    setTimeout(() => setIsAnimating(false), 800);
76|  }, [isAnimating, currentIndex]);
77|
78|  useEffect(() => {
79|    if (isPaused) return;
80|    
81|    timeoutRef.current = setTimeout(() => {
82|      goToNext();
83|    }, autoPlayInterval);
84|
85|    return () => {
86|      if (timeoutRef.current) {
87|        clearTimeout(timeoutRef.current);
88|      }
89|    };
90|  }, [currentIndex, isPaused, autoPlayInterval, goToNext]);
91|
92|  const handleMouseEnter = () => setIsPaused(true);
93|  const handleMouseLeave = () => setIsPaused(false);
94|
95|  const currentSlide = slidesData[currentIndex];
96|  const prevIndex = (currentIndex - 1 + slidesData.length) % slidesData.length;
97|  const nextIndex = (currentIndex + 1) % slidesData.length;
98|
99|  return (
100|    <div 
101|      className="parallax-slider"
102|      onMouseEnter={handleMouseEnter}
103|      onMouseLeave={handleMouseLeave}
104|      data-testid="parallax-slider"
105|    >
106|      {/* Layer 1: Background Images */}
107|      <div className="parallax-bg-container">
108|        {[prevIndex, currentIndex, nextIndex].map((idx) => (
109|          <div
110|            key={idx}
111|            className={`parallax-bg ${
112|              idx === currentIndex ? 'active' : ''
113|            }`}
114|            style={{ backgroundImage: `url(${slidesData[idx].bg})` }}
115|          />
116|        ))}
117|      </div>
118|
119|      {/* Layer 2: Text Content */}
120|      <div className={`parallax-content ${isAnimating ? 'animating' : ''}`}>
121|        <div className="content-wrapper">
122|          <div className="content-badges">
123|            <span className="badge-primary" data-testid="slide-rating">★ {currentSlide.rating}</span>
124|            <span className="badge-secondary">{currentSlide.year}</span>
125|          </div>
126|          
127|          <h1 className="content-title" data-testid="slide-title">
128|            {currentSlide.title}
129|          </h1>
130|          
131|          <p className="content-description" data-testid="slide-description">
132|            {currentSlide.description}
133|          </p>
134|          
135|          <div className="content-tags">
136|            {currentSlide.tags.map((tag, i) => (
137|              <span key={i} className="tag">{tag}</span>
138|            ))}
139|          </div>
140|          
141|          <div className="content-buttons">
142|            <button 
143|              className="btn-primary"
144|              onClick={() => window.open(currentSlide.link, '_blank')}
145|              data-testid="btn-play"
146|            >
147|              <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
148|                <path d="M8 5v14l11-7z"/>
149|              </svg>
150|              Xem Ngay
151|            </button>
152|            <button 
153|              className="btn-secondary"
154|              onClick={() => window.open(currentSlide.link, '_blank')}
155|              data-testid="btn-info"
156|            >
157|              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2">
158|                <circle cx="12" cy="12" r="10"/>
159|                <line x1="12" y1="16" x2="12" y2="12"/>
160|                <line x1="12" y1="8" x2="12.01" y2="8"/>
161|              </svg>
162|              Thông Tin
163|            </button>
164|          </div>
165|        </div>
166|      </div>
167|
168|      {/* Layer 3: Character Images */}
169|      <div className="parallax-character-container">
170|        {[prevIndex, currentIndex, nextIndex].map((idx) => {
171|          const isActive = idx === currentIndex;
172|          const isExiting = isAnimating && idx === (direction === 'next' ? prevIndex : nextIndex);
173|          const isEntering = isAnimating && idx === (direction === 'next' ? nextIndex : prevIndex) && !isActive;
174|          
175|          return (
176|            <div
177|              key={`char-${idx}`}
178|              className={`parallax-character ${
179|                isActive ? 'active' : ''
180|              } ${isExiting ? 'exiting' : ''} ${
181|                isEntering ? 'entering' : ''
182|              } ${direction}`}
183|            >
184|              <img 
185|                src={slidesData[idx].character} 
186|                alt={slidesData[idx].title}
187|                loading="lazy"
188|              />
189|            </div>
190|          );
191|        })}
192|      </div>
193|
194|      {/* Navigation Arrows */}
195|      <button 
196|        className="nav-arrow nav-prev"
197|        onClick={goToPrev}
198|        disabled={isAnimating}
199|        aria-label="Previous slide"
200|        data-testid="btn-prev"
201|      >
202|        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2">
203|          <polyline points="15 18 9 12 15 6"/>
204|        </svg>
205|      </button>
206|      
207|      <button 
208|        className="nav-arrow nav-next"
209|        onClick={goToNext}
210|        disabled={isAnimating}
211|        aria-label="Next slide"
212|        data-testid="btn-next"
213|      >
214|        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2">
215|          <polyline points="9 18 15 12 9 6"/>
216|        </svg>
217|      </button>
218|
219|      {/* Pagination Dots */}
220|      <div className="pagination-dots" data-testid="pagination-dots">
221|        {slidesData.map((_, idx) => (
222|          <button
223|            key={idx}
224|            className={`dot ${idx === currentIndex ? 'active' : ''}`}
225|            onClick={() => goToSlide(idx)}
226|            disabled={isAnimating}
227|            aria-label={`Go to slide ${idx + 1}`}
228|            data-testid={`dot-${idx}`}
229|          />
230|        ))}
231|      </div>
232|    </div>
233|  );
234|};
235|
236|export default ParallaxSlider;
?>