// Файл: js/slider.js
// Назначение: Fade-слайдер с прогресс-баром для главной страницы

class ImageSlider {
    constructor(containerId, options = {}) {
        this.container = document.getElementById(containerId);
        if (!this.container) return;

        this.slides = this.container.querySelectorAll('.slide');
        this.prevBtn = this.container.querySelector('.prev');
        this.nextBtn = this.container.querySelector('.next');
        this.dotsContainer = this.container.querySelector('.slider-dots');
        this.progressBar = this.container.querySelector('.slider-progress-bar');
        this.counterCurrent = this.container.querySelector('.slider-counter-current');

        this.currentSlide = 0;
        this.slideCount = this.slides.length;
        this.autoPlayInterval = options.autoPlayInterval || 5000;
        this.isAutoPlaying = options.autoPlay !== false;
        this.autoPlayTimer = null;
        this.progressTimer = null;
        this.progressStart = null;
        this.touchStartX = 0;
        this.touchEndX = 0;
        this.isTransitioning = false;

        this.init();
    }

    init() {
        if (this.slideCount === 0) return;

        this.createDots();
        this.showSlide(0, false);
        this.addEventListeners();

        if (this.isAutoPlaying) {
            this.startAutoPlay();
        }
    }

    createDots() {
        if (!this.dotsContainer) return;

        this.dotsContainer.innerHTML = '';
        for (let i = 0; i < this.slideCount; i++) {
            const dot = document.createElement('button');
            dot.type = 'button';
            dot.classList.add('dot');
            dot.setAttribute('aria-label', `Слайд ${i + 1}`);
            dot.dataset.index = i;
            dot.addEventListener('click', () => this.goToSlide(i));
            this.dotsContainer.appendChild(dot);
        }
    }

    showSlide(index, animate = true) {
        if (this.isTransitioning && animate) return;

        if (index < 0) index = this.slideCount - 1;
        if (index >= this.slideCount) index = 0;

        if (animate) {
            this.isTransitioning = true;
            setTimeout(() => { this.isTransitioning = false; }, 700);
        }

        this.slides.forEach((slide, i) => {
            slide.classList.toggle('active', i === index);
        });

        const dots = this.dotsContainer?.querySelectorAll('.dot');
        if (dots) {
            dots.forEach((dot, i) => {
                dot.classList.toggle('active', i === index);
            });
        }

        if (this.counterCurrent) {
            this.counterCurrent.textContent = String(index + 1).padStart(2, '0');
        }

        this.currentSlide = index;
        this.resetProgress();
    }

    nextSlide() {
        this.showSlide(this.currentSlide + 1);
    }

    prevSlide() {
        this.showSlide(this.currentSlide - 1);
    }

    goToSlide(index) {
        if (index === this.currentSlide) return;
        this.showSlide(index);
        this.resetAutoPlay();
    }

    startProgress() {
        if (!this.progressBar) return;

        this.progressBar.style.transition = 'none';
        this.progressBar.style.width = '0%';

        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                this.progressBar.style.transition = `width ${this.autoPlayInterval}ms linear`;
                this.progressBar.style.width = '100%';
            });
        });
    }

    resetProgress() {
        if (this.progressTimer) {
            clearTimeout(this.progressTimer);
        }
        this.startProgress();
    }

    startAutoPlay() {
        this.stopAutoPlay();
        this.startProgress();
        this.autoPlayTimer = setInterval(() => {
            this.nextSlide();
        }, this.autoPlayInterval);
    }

    stopAutoPlay() {
        if (this.autoPlayTimer) {
            clearInterval(this.autoPlayTimer);
            this.autoPlayTimer = null;
        }
        if (this.progressBar) {
            this.progressBar.style.transition = 'none';
        }
    }

    resetAutoPlay() {
        if (this.isAutoPlaying) {
            this.stopAutoPlay();
            this.startAutoPlay();
        }
    }

    addEventListeners() {
        this.prevBtn?.addEventListener('click', () => {
            this.prevSlide();
            this.resetAutoPlay();
        });

        this.nextBtn?.addEventListener('click', () => {
            this.nextSlide();
            this.resetAutoPlay();
        });

        this.container.addEventListener('touchstart', (e) => {
            this.touchStartX = e.changedTouches[0].screenX;
        }, { passive: true });

        this.container.addEventListener('touchend', (e) => {
            this.touchEndX = e.changedTouches[0].screenX;
            this.handleSwipe();
        }, { passive: true });

        this.container.addEventListener('mouseenter', () => {
            if (this.isAutoPlaying) {
                this.stopAutoPlay();
            }
        });

        this.container.addEventListener('mouseleave', () => {
            if (this.isAutoPlaying) {
                this.startAutoPlay();
            }
        });
    }

    handleSwipe() {
        const swipeThreshold = 50;
        const diff = this.touchEndX - this.touchStartX;

        if (Math.abs(diff) > swipeThreshold) {
            if (diff > 0) {
                this.prevSlide();
            } else {
                this.nextSlide();
            }
            this.resetAutoPlay();
        }
    }
}

document.addEventListener('DOMContentLoaded', () => {
    new ImageSlider('main-slider', {
        autoPlayInterval: 5000,
        autoPlay: true,
    });
});
