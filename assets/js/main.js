/**
 * AidPak Main JavaScript File
 * Contains all interactive functionality for the application
 */

// Global variables
let searchTimeout;
let originalPlaceholder;

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    initializeApp();
});

/**
 * Initialize application
 */
function initializeApp() {
    initializeSearch();
    initializeBookmarks();
    initializeSuggestionTags();
    initializeGuideCards();
    initializeEmergencyActions();
    initializeMobileMenu();
    initializeBackToTop();
    initializeLanguageSwitcher();
    initializeScrollIndicator();
    initializeNavbarScroll();
    initializeSmoothScroll();
    initializeAOSRefresh();
    // initializeTypewriter(); // Replaced by optimized system
}

/**
 * Initialize search functionality
 */
function initializeSearch() {
    const searchInput = document.getElementById('searchInput');
    const searchButton = document.getElementById('searchButton');
    
    if (!searchInput) return;
    
    originalPlaceholder = searchInput.placeholder;
    
    // Live search with typing effect
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        const query = this.value.trim();
        
        if (query.length < 2) {
            searchInput.placeholder = originalPlaceholder;
            return;
        }
        
        searchTimeout = setTimeout(() => {
            performSearchWithTyping(query, searchInput);
        }, 500);
    });
    
    // Search on Enter key or button click
    function performSearch() {
        const query = searchInput.value.trim();
        if (query) {
            window.location.href = 'search.php?q=' + encodeURIComponent(query);
        }
    }
    
    searchInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            performSearch();
        }
    });
    
    if (searchButton) {
        searchButton.addEventListener('click', function(e) {
            e.preventDefault();
            performSearch();
        });
    }
}

/**
 * Perform search and show results with typing effect
 */
function performSearchWithTyping(query, searchInput) {
    // Mock search results (in production, this would be an API call)
    const mockResults = [
        'CPR Guide - Learn proper CPR techniques',
        'First Aid Kit - Essential items for home',
        'Heart Attack - Emergency response steps',
        'Burn Treatment - Immediate care for burns',
        'Choking Relief - Heimlich maneuver guide',
        'Fracture Care - Broken bone first aid'
    ];
    
    const filtered = mockResults.filter(result => 
        result.toLowerCase().includes(query.toLowerCase())
    );
    
    if (filtered.length > 0) {
        typeMessageInInput(searchInput, filtered[0]);
    } else {
        typeMessageInInput(searchInput, window.AidPakLang?.texts?.noResults || `No results found for "${query}"`);
    }
}

/**
 * Type message in input field with typing effect
 */
function typeMessageInInput(input, message) {
    const originalValue = input.value;
    let index = 0;
    
    // Clear and start typing
    input.value = '';
    
    function typeChar() {
        if (index < message.length) {
            input.value += message.charAt(index);
            index++;
            setTimeout(typeChar, 50); // Typing speed
        } else {
            // After typing complete, wait 2 seconds then restore
            setTimeout(() => {
                input.value = originalValue;
                input.focus();
            }, 2000);
        }
    }
    
    typeChar();
}

/**
 * Initialize bookmark functionality
 */
function initializeBookmarks() {
    restoreBookmarkedNumbers();
    
    // Add click handlers to bookmark buttons
    document.addEventListener('click', function(e) {
        if (e.target.closest('.bookmark-button')) {
            const button = e.target.closest('.bookmark-button');
            const number = button.getAttribute('data-number') || 
                          button.getAttribute('onclick')?.match(/'(\d+)'/)?.[1];
            
            if (number) {
                toggleBookmark(number, button);
            }
        }
    });
}

/**
 * Toggle bookmark state
 */
function toggleBookmark(number, button) {
    const isBookmarked = button.classList.contains('bookmarked');
    
    if (isBookmarked) {
        // Remove bookmark state
        button.classList.remove('bookmarked');
        button.innerHTML = '<i class="fas fa-bookmark"></i><span>🔖</span>';
        button.style.background = 'rgba(255, 193, 7, 0.1)';
        button.style.borderColor = 'rgba(255, 193, 7, 0.2)';
        button.style.color = '#ffc107';
        sessionStorage.removeItem('bookmarked_' + number);
    } else {
        // Add bookmark state
        button.classList.add('bookmarked');
        button.innerHTML = '<i class="fas fa-check"></i><span>✅</span>';
        button.style.background = 'rgba(0, 200, 81, 0.2)';
        button.style.borderColor = 'rgba(0, 200, 81, 0.3)';
        button.style.color = '#00A846';
        sessionStorage.setItem('bookmarked_' + number, 'true');
    }
}

/**
 * Restore bookmarked numbers on page load
 */
function restoreBookmarkedNumbers() {
    const numbers = ['115', '16', '15', '1021'];
    numbers.forEach(number => {
        if (sessionStorage.getItem('bookmarked_' + number) === 'true') {
            const button = document.querySelector(`button[onclick*="${number}"]`);
            if (button) {
                button.classList.add('bookmarked');
                button.innerHTML = '<i class="fas fa-check"></i><span>✅</span>';
                button.style.background = 'rgba(0, 200, 81, 0.2)';
                button.style.borderColor = 'rgba(0, 200, 81, 0.3)';
                button.style.color = '#00A846';
            }
        }
    });
}

/**
 * Initialize suggestion tags
 */
function initializeSuggestionTags() {
    const suggestionTags = document.querySelectorAll('.suggestion-tag');
    const searchInput = document.getElementById('searchInput');
    
    if (!suggestionTags.length || !searchInput) return;
    
    suggestionTags.forEach(tag => {
        tag.addEventListener('click', function() {
            searchInput.value = this.textContent.trim();
            searchInput.focus();
        });
    });
}

/**
 * Initialize guide cards
 */
function initializeGuideCards() {
    const guideCards = document.querySelectorAll('.guide-card');
    
    guideCards.forEach(card => {
        // Click navigation
        card.addEventListener('click', function(e) {
            if (e.target.tagName !== 'A') {
                const onclickAttr = this.getAttribute('onclick');
                if (onclickAttr) {
                    const url = onclickAttr.match(/'([^']*)'/) || onclickAttr.match(/"([^"]*)"/);
                    if (url && url[1]) {
                        window.location.href = url[1];
                    }
                }
            }
        });

        // Hover effects
        card.addEventListener('mouseenter', function() {
            const img = this.querySelector('.guide-image');
            if (img) img.style.transform = 'scale(1.02)';
        });

        card.addEventListener('mouseleave', function() {
            const img = this.querySelector('.guide-image');
            if (img) img.style.transform = 'scale(1)';
        });
    });
}

/**
 * Initialize emergency action cards
 */
function initializeEmergencyActions() {
    const emergencyCards = document.querySelectorAll('.emergency-action-card');
    
    emergencyCards.forEach(card => {
        card.addEventListener('click', function() {
            const onclickAttr = this.getAttribute('onclick');
            if (onclickAttr) {
                const guideType = onclickAttr.match(/'([^']*)'/)?.[1];
                if (guideType) {
                    openEmergencyGuide(guideType);
                }
            }
        });
    });
}

/**
 * Open emergency guide
 */
function openEmergencyGuide(guideType) {
    // console.log('Opening emergency guide:', guideType);
    
    // Map guide types to specific IDs in the database/guide system
    const typeToId = {
        'heart-attack': 1,
        'choking': 2,
        'burns': 3,
        'cuts-wounds': 4,
        'fractures': 5,
        'snake-bites': 6
    };
    
    const guideId = typeToId[guideType] || 1;
    
    // Redirect to the detail page
    window.location.href = 'guide-detail.php?id=' + guideId;
}

/**
 * Initialize mobile menu
 */
function initializeMobileMenu() {
    const navbarToggler = document.querySelector('.navbar-toggler');
    const navbarNav = document.querySelector('#navbarNav');
    
    if (navbarToggler && navbarNav) {
        navbarToggler.addEventListener('click', function() {
            navbarNav.classList.toggle('show');
        });
    }
}

/**
 * Initialize back to top button
 */
function initializeBackToTop() {
    const backToTopButton = document.getElementById('backToTop');
    
    if (!backToTopButton) return;
    
    window.addEventListener('scroll', function() {
        if (window.pageYOffset > 300) {
            backToTopButton.style.display = 'block';
        } else {
            backToTopButton.style.display = 'none';
        }
    });
    
    backToTopButton.addEventListener('click', function() {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
}

/**
 * Initialize language switcher
 */
function initializeLanguageSwitcher() {
    const langButtons = document.querySelectorAll('.btn-group .btn');
    
    langButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const lang = this.textContent.trim();
            const currentUrl = new URL(window.location.href);
            currentUrl.searchParams.set('lang', lang.toLowerCase());
            window.location.href = currentUrl.toString();
        });
    });
}

/**
 * Copy emergency numbers to clipboard
 */
function copyNumber(number) {
    navigator.clipboard.writeText(number).then(function() {
        showNotification('Number copied to clipboard!', 'success');
    }).catch(function(err) {
        // console.error('Failed to copy number: ', err);
        showNotification('Failed to copy number', 'error');
    });
}

/**
 * Show notification
 */
function showNotification(message, type = 'info') {
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
    notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    notification.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.body.appendChild(notification);
    
    // Auto-remove after 3 seconds
    setTimeout(() => {
        if (notification.parentNode) {
            notification.parentNode.removeChild(notification);
        }
    }, 3000);
}

/**
 * Navigate to blog
 */
function navigateToBlog(url) {
    window.location.href = url;
}

/**
 * Share blog functionality
 */
function shareBlog(blogId, title) {
    if (navigator.share) {
        navigator.share({
            title: title,
            text: 'Check out this health tip from AidPak',
            url: `${window.location.origin}/blog-detail.php?id=${blogId}` 
        });
    } else {
        const url = `${window.location.origin}/blog-detail.php?id=${blogId}`;
        const text = `${title} - ${url}`;
        navigator.clipboard.writeText(text);
        showNotification('Link copied to clipboard!', 'success');
    }
}

/**
 * Lazy load images
 */
function lazyLoadImages() {
    const images = document.querySelectorAll('img[data-src]');
    
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src;
                    img.classList.add('loaded');
                    observer.unobserve(img);
                }
            });
        });

        images.forEach(img => imageObserver.observe(img));
    } else {
        // Fallback for older browsers
        images.forEach(img => {
            img.src = img.dataset.src;
            img.classList.add('loaded');
        });
    }
}

/**
 * Smooth scroll for anchor links
 */
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({ behavior: 'smooth' });
        }
    });
});

/**
 * Handle keyboard navigation
 */
document.addEventListener('keydown', function(e) {
    // ESC key to close modals
    if (e.key === 'Escape') {
        const modals = document.querySelectorAll('.modal.show');
        modals.forEach(modal => {
            const bsModal = bootstrap.Modal.getInstance(modal);
            if (bsModal) bsModal.hide();
        });
    }
});

/**
 * Initialize tooltips
 */
function initializeTooltips() {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
}

// Initialize tooltips when DOM is ready
document.addEventListener('DOMContentLoaded', initializeTooltips);

/**
 * AJAX helper function
 */
function ajaxRequest(url, method = 'GET', data = null) {
    return fetch(url, {
        method: method,
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: data ? JSON.stringify(data) : null
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .catch(error => {
        // console.error('AJAX Error:', error);
        throw error;
    });
}

/**
 * Debounce function
 */
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

/**
 * Throttle function
 */
function throttle(func, limit) {
    let inThrottle;
    return function() {
        const args = arguments;
        const context = this;
        if (!inThrottle) {
            func.apply(context, args);
            inThrottle = true;
            setTimeout(() => inThrottle = false, limit);
        }
    }
}

/**
 * Initialize scroll progress indicator
 */
function initializeScrollIndicator() {
    // Create scroll indicator element
    const indicator = document.createElement('div');
    indicator.className = 'scroll-indicator';
    indicator.style.width = '0%';
    document.body.appendChild(indicator);
    
    // Update scroll progress
    window.addEventListener('scroll', throttle(() => {
        const scrollTop = window.pageYOffset;
        const docHeight = document.documentElement.scrollHeight - window.innerHeight;
        const scrollPercent = (scrollTop / docHeight) * 100;
        indicator.style.width = scrollPercent + '%';
    }, 50));
}

/**
 * Initialize navbar scroll effect
 */
function initializeNavbarScroll() {
    const header = document.querySelector('.header');
    if (!header) return;
    
    window.addEventListener('scroll', throttle(() => {
        if (window.pageYOffset > 50) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
    }, 100));
}

/**
 * Initialize smooth scroll for anchor links
 */
function initializeSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const targetId = this.getAttribute('href');
            if (targetId === '#') return;
            
            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                e.preventDefault();
                targetElement.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
}

/**
 * Refresh AOS animations on dynamic content
 */
function initializeAOSRefresh() {
    // Refresh AOS when new content is loaded
    if (typeof AOS !== 'undefined') {
        // Refresh after images load
        window.addEventListener('load', () => {
            AOS.refresh();
        });
        
        // Refresh on resize
        window.addEventListener('resize', debounce(() => {
            AOS.refresh();
        }, 250));
    }
}

// Export functions for global use
window.AidPak = {
    copyNumber,
    shareBlog,
    navigateToBlog,
    openEmergencyGuide,
    showNotification,
    ajaxRequest,
    debounce,
    throttle
};

/* Old typewriter functions replaced by optimized system */

/**
 * Initialize mobile menu toggle
 */
function initializeMobileMenu() {
    const navToggle = document.getElementById('navToggle');
    const navMenu = document.getElementById('navMenu');
    const navOverlay = document.getElementById('navOverlay');
    
    if (!navToggle || !navMenu || !navOverlay) return;
    
    function toggleMenu() {
        navMenu.classList.toggle('active');
        navOverlay.classList.toggle('active');
        document.body.style.overflow = navMenu.classList.contains('active') ? 'hidden' : '';
        
        const icon = navToggle.querySelector('i');
        if (navMenu.classList.contains('active')) {
            icon.classList.replace('bi-list', 'bi-x-lg');
        } else {
            icon.classList.replace('bi-x-lg', 'bi-list');
        }
    }
    
    navToggle.addEventListener('click', toggleMenu);
    navOverlay.addEventListener('click', toggleMenu);
    
    // Close menu when clicking on a link
    const navLinks = navMenu.querySelectorAll('.nav-link');
    navLinks.forEach(link => {
        link.addEventListener('click', () => {
            if (navMenu.classList.contains('active')) {
                toggleMenu();
            }
        });
    });
}

/**
 * Initialize navbar scroll effect
 */
function initializeNavbarScroll() {
    const mainNav = document.querySelector('.main-nav');
    
    if (!mainNav) return;
    
    window.addEventListener('scroll', function() {
        if (window.scrollY > 50) {
            mainNav.classList.add('sticky');
        } else {
            mainNav.classList.remove('sticky');
        }
    });
}

/**
 * Initialize favorite status for emergency cards from localStorage
 */
function initializeBookmarks() {
    const favorites = JSON.parse(localStorage.getItem('aidpak_favorites')) || [];
    
    const favButtons = document.querySelectorAll('.fav-button');
    favButtons.forEach(button => {
        const id = button.getAttribute('data-id');
        if (favorites.includes(id)) {
            button.classList.add('active');
        }
    });
}

/**
 * Toggle favorite status for an emergency service
 * @param {string} id - Unique identifier for the service
 * @param {HTMLElement} element - The button element that was clicked
 */
function toggleFavorite(id, element) {
    let favorites = JSON.parse(localStorage.getItem('aidpak_favorites')) || [];
    const index = favorites.indexOf(id);
    
    if (index === -1) {
        // Add to favorites
        favorites.push(id);
        element.classList.add('active');
        showNotification('Added to favorites', 'success');
    } else {
        // Remove from favorites
        favorites.splice(index, 1);
        element.classList.remove('active');
        showNotification('Removed from favorites', 'info');
    }
    
    // Save to localStorage
    localStorage.setItem('aidpak_favorites', JSON.stringify(favorites));
    
    // Optional: Add haptic feedback if supported
    if (window.navigator && window.navigator.vibrate) {
        window.navigator.vibrate(50);
    }
}

// Map the old toggleBookmark to the new toggleFavorite for compatibility
function toggleBookmark(id, element) {
    toggleFavorite(id, element);
}

function initializeSuggestionTags() {}
function initializeGuideCards() {}
function initializeEmergencyActions() {}
function initializeBackToTop() {}
function initializeLanguageSwitcher() {}
function initializeScrollIndicator() {}
function initializeSmoothScroll() {}
function initializeAOSRefresh() {}

