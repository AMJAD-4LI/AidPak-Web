/**
 * Ultra-Optimized Typewriter Animation System
 * Maximum performance with minimal footprint
 */

class OptimizedTypewriter {
    constructor() {
        this.elements = new Map(); // Use Map for better performance
        this.observer = null;
        this.animationFrame = null;
        this.isDestroyed = false;
        this.sessionKey = 'typewriter_visited';
        this.performanceMode = this.detectPerformanceMode();
        
        this.init();
    }

    init() {
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', () => this.setup());
        } else {
            this.setup();
        }
    }

    setup() {
        this.setupIntersectionObserver();
        this.findAndInitializeElements();
        this.bindEvents();
    }

    detectPerformanceMode() {
        // Check for reduced motion preference
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            return 'reduced';
        }

        // Check for low-end device indicators
        const isLowEnd = (
            navigator.hardwareConcurrency <= 2 ||
            navigator.deviceMemory <= 2 ||
            /Android|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)
        );

        // Check for small screens
        const isSmallScreen = window.innerWidth <= 768;

        if (isLowEnd || isSmallScreen) {
            return 'low-performance';
        }

        return 'high-performance';
    }

    setupIntersectionObserver() {
        const options = {
            root: null,
            rootMargin: '50px',
            threshold: 0.1
        };

        this.observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    this.startAnimation(entry.target);
                } else {
                    this.pauseAnimation(entry.target);
                }
            });
        }, options);
    }

    findAndInitializeElements() {
        // Find elements with data-typing attribute or legacy classes
        const selectors = [
            '[data-typing="true"]',
            '.typewriter-hero',
            '.typewriter-section',
            '.typewriter-logo',
            '.typewriter-subtle'
        ];

        const elements = [];
        selectors.forEach(selector => {
            elements.push(...document.querySelectorAll(selector));
        });

        // Remove duplicates
        const uniqueElements = [...new Set(elements)];

        uniqueElements.forEach(element => {
            this.initializeElement(element);
        });
    }

    initializeElement(element) {
        if (this.elements.has(element) || element.classList.contains('typewriter-initialized')) {
            return;
        }

        // Skip if already visited in session and not forced
        if (this.hasVisitedSession() && element.dataset.typingForce !== 'true') {
            this.showCompleteText(element);
            return;
        }

        // Skip animations in reduced motion mode
        if (this.performanceMode === 'reduced') {
            this.showCompleteText(element);
            return;
        }

        const config = this.getElementConfig(element);
        this.elements.set(element, {
            ...config,
            isAnimating: false,
            isPaused: false,
            currentIndex: 0,
            startTime: null,
            animationId: null
        });

        element.classList.add('typewriter-optimized', 'typewriter-initialized');
        
        // Start observing
        this.observer.observe(element);
    }

    getElementConfig(element) {
        const text = element.textContent.trim();
        const type = this.getTypewriterType(element);
        
        // Get data attributes with fallbacks
        const speed = parseInt(element.dataset.speed) || this.getDefaultSpeed(type);
        const delay = parseInt(element.dataset.delay) || this.getDefaultDelay(type);
        const easing = element.dataset.easing || 'cubic-bezier(0.25, 0.46, 0.45, 0.94)';

        return {
            text,
            type,
            speed,
            delay,
            easing,
            duration: this.calculateDuration(text, speed)
        };
    }

    getTypewriterType(element) {
        if (element.dataset.typingType) return element.dataset.typingType;
        if (element.classList.contains('typewriter-hero')) return 'hero';
        if (element.classList.contains('typewriter-section')) return 'section';
        if (element.classList.contains('typewriter-logo')) return 'logo';
        if (element.classList.contains('typewriter-subtle')) return 'subtle';
        return 'default';
    }

    getDefaultSpeed(type) {
        const speeds = {
            hero: 80,
            section: 60,
            logo: 50,
            subtle: 30,
            default: 50
        };
        return speeds[type] || speeds.default;
    }

    getDefaultDelay(type) {
        const delays = {
            hero: 300,
            section: 500,
            logo: 200,
            subtle: 100,
            default: 200
        };
        return delays[type] || delays.default;
    }

    calculateDuration(text, speed) {
        return (text.length * speed) + 1000; // Add buffer time
    }

    startAnimation(element) {
        const config = this.elements.get(element);
        if (!config || config.isAnimating || config.isPaused) return;

        config.isAnimating = true;
        config.startTime = performance.now();

        // Clear element and set up for animation
        element.textContent = '';
        element.classList.add('typewriter-active');

        // Use requestAnimationFrame for smooth animation
        this.animateText(element, config);
    }

    animateText(element, config) {
        const animate = (timestamp) => {
            if (this.isDestroyed) return;

            const elapsed = timestamp - config.startTime - config.delay;
            
            if (elapsed < 0) {
                // Still in delay phase
                config.animationId = requestAnimationFrame(animate);
                return;
            }

            const progress = Math.min(elapsed / config.duration, 1);
            const charIndex = Math.floor(progress * config.text.length);

            if (charIndex !== config.currentIndex) {
                // Only update DOM when character changes
                element.textContent = config.text.substring(0, charIndex);
                config.currentIndex = charIndex;
            }

            if (progress < 1) {
                config.animationId = requestAnimationFrame(animate);
            } else {
                this.completeAnimation(element, config);
            }
        };

        config.animationId = requestAnimationFrame(animate);
    }

    pauseAnimation(element) {
        const config = this.elements.get(element);
        if (!config || !config.isAnimating) return;

        config.isPaused = true;
        
        if (config.animationId) {
            cancelAnimationFrame(config.animationId);
            config.animationId = null;
        }
    }

    completeAnimation(element, config) {
        config.isAnimating = false;
        element.classList.add('typewriter-complete');
        element.classList.remove('typewriter-active');

        // Mark session as visited
        this.markSessionVisited();

        // Trigger completion event
        element.dispatchEvent(new CustomEvent('typewriterComplete', {
            detail: { element, text: config.text }
        }));

        // Clean up after delay
        setTimeout(() => {
            this.observer.unobserve(element);
        }, 5000);
    }

    showCompleteText(element) {
        element.classList.add('typewriter-optimized', 'typewriter-complete');
        element.textContent = element.textContent.trim();
    }

    hasVisitedSession() {
        return sessionStorage.getItem(this.sessionKey) === 'true';
    }

    markSessionVisited() {
        sessionStorage.setItem(this.sessionKey, 'true');
    }

    bindEvents() {
        // Handle visibility change for performance
        document.addEventListener('visibilitychange', () => {
            if (document.hidden) {
                this.pauseAllAnimations();
            } else {
                this.resumeVisibleAnimations();
            }
        });

        // Handle window resize for responsive adjustments
        let resizeTimeout;
        window.addEventListener('resize', () => {
            clearTimeout(resizeTimeout);
            resizeTimeout = setTimeout(() => {
                this.handleResize();
            }, 250);
        });

        // Clean up on page unload
        window.addEventListener('beforeunload', () => {
            this.destroy();
        });
    }

    pauseAllAnimations() {
        this.elements.forEach((config, element) => {
            if (config.isAnimating) {
                this.pauseAnimation(element);
            }
        });
    }

    resumeVisibleAnimations() {
        this.elements.forEach((config, element) => {
            if (config.isPaused && this.isElementVisible(element)) {
                config.isPaused = false;
                this.startAnimation(element);
            }
        });
    }

    isElementVisible(element) {
        const rect = element.getBoundingClientRect();
        return (
            rect.top >= -50 &&
            rect.left >= -50 &&
            rect.bottom <= window.innerHeight + 50 &&
            rect.right <= window.innerWidth + 50
        );
    }

    handleResize() {
        // Re-initialize elements that might need new configurations
        this.findAndInitializeElements();
    }

    // Public API methods
    addElement(element, options = {}) {
        if (options.text) {
            element.textContent = options.text;
        }
        
        if (options.speed) element.dataset.speed = options.speed;
        if (options.delay) element.dataset.delay = options.delay;
        if (options.easing) element.dataset.easing = options.easing;
        if (options.type) element.dataset.typingType = options.type;
        
        element.dataset.typing = 'true';
        this.initializeElement(element);
    }

    restartElement(element) {
        const config = this.elements.get(element);
        if (!config) return;

        // Reset state
        config.currentIndex = 0;
        config.isAnimating = false;
        config.isPaused = false;
        
        if (config.animationId) {
            cancelAnimationFrame(config.animationId);
            config.animationId = null;
        }

        element.classList.remove('typewriter-complete', 'typewriter-active');
        element.textContent = '';

        // Restart animation
        this.startAnimation(element);
    }

    destroy() {
        if (this.isDestroyed) return;
        
        this.isDestroyed = true;

        // Cancel all animations
        this.elements.forEach((config) => {
            if (config.animationId) {
                cancelAnimationFrame(config.animationId);
            }
        });

        // Disconnect observer
        if (this.observer) {
            this.observer.disconnect();
        }

        // Clear references
        this.elements.clear();
    }
}

// Auto-initialize with performance optimization
let typewriterInstance = null;

function initializeTypewriter() {
    if (typewriterInstance) return;
    
    // Only initialize if not in reduced motion mode
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    typewriterInstance = new OptimizedTypewriter();
    
    // Global access
    window.OptimizedTypewriter = OptimizedTypewriter;
    window.typewriter = typewriterInstance;
}

// Initialize when DOM is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeTypewriter);
} else {
    initializeTypewriter();
}

// Export for module systems
if (typeof module !== 'undefined' && module.exports) {
    module.exports = OptimizedTypewriter;
}
