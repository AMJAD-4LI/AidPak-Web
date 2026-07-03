// Guide Detail Page JavaScript

document.addEventListener('DOMContentLoaded', function() {
    
    // Language Toggle Functionality
    const langTabs = document.querySelectorAll('.lang-tab');
    const stepTextEn = document.querySelectorAll('.step-text-en');
    const stepTextUr = document.querySelectorAll('.step-text-ur');
    
    langTabs.forEach(tab => {
        tab.addEventListener('click', function() {
            // Remove active class from all tabs
            langTabs.forEach(t => t.classList.remove('active'));
            // Add active class to clicked tab
            this.classList.add('active');
            
            const lang = this.getAttribute('data-lang');
            
            // Show/hide language content based on selection
            stepTextEn.forEach(text => {
                if (lang === 'en') {
                    text.style.display = 'block';
                } else if (lang === 'ur') {
                    text.style.display = 'none';
                } else if (lang === 'both') {
                    text.style.display = 'block';
                }
            });
            
            stepTextUr.forEach(text => {
                if (lang === 'en') {
                    text.style.display = 'none';
                } else if (lang === 'ur') {
                    text.style.display = 'block';
                } else if (lang === 'both') {
                    text.style.display = 'block';
                }
            });
            
            // Adjust grid layout for 'both' option
            const stepTexts = document.querySelectorAll('.step-texts');
            stepTexts.forEach(texts => {
                if (lang === 'both') {
                    texts.style.gridTemplateColumns = '1fr 1fr';
                } else {
                    texts.style.gridTemplateColumns = '1fr';
                }
            });
        });
    });
    
    // Search functionality
    const searchInput = document.querySelector('.search-input-sidebar');
    const guideItems = document.querySelectorAll('.guide-item');
    
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            
            guideItems.forEach(item => {
                const title = item.querySelector('.guide-item-title').textContent.toLowerCase();
                const desc = item.querySelector('.guide-item-desc').textContent.toLowerCase();
                
                if (title.includes(searchTerm) || desc.includes(searchTerm)) {
                    item.style.display = 'flex';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    }
    
    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    // Add animation to step items when they come into view
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);
    
    // Observe step items for animation
    document.querySelectorAll('.step-item').forEach((item, index) => {
        item.style.opacity = '0';
        item.style.transform = 'translateY(30px)';
        item.style.transition = `all 0.6s ease ${index * 0.1}s`;
        observer.observe(item);
    });
    
    // Emergency button pulse effect
    const emergencyBtn = document.querySelector('.btn-emergency-call');
    if (emergencyBtn) {
        setInterval(() => {
            emergencyBtn.style.boxShadow = '0 6px 20px rgba(239, 68, 68, 0.6)';
            setTimeout(() => {
                emergencyBtn.style.boxShadow = '0 4px 16px rgba(239, 68, 68, 0.4)';
            }, 1000);
        }, 3000);
    }
    
    // Share functionality
    const socialIcons = document.querySelectorAll('.social-icon');
    socialIcons.forEach(icon => {
        icon.addEventListener('click', function(e) {
            e.preventDefault();
            const url = window.location.href;
            const title = document.querySelector('.guide-title').textContent;
            
            if (this.classList.contains('facebook')) {
                window.open(`https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(url)}`, '_blank', 'width=600,height=400');
            } else if (this.classList.contains('twitter')) {
                window.open(`https://twitter.com/intent/tweet?text=${encodeURIComponent(title)}&url=${encodeURIComponent(url)}`, '_blank', 'width=600,height=400');
            } else if (this.classList.contains('whatsapp')) {
                window.open(`https://wa.me/?text=${encodeURIComponent(title + ' ' + url)}`, '_blank');
            }
        });
    });
    
    // Explore all guides button
    const exploreBtn = document.querySelector('.btn-explore-all');
    if (exploreBtn) {
        exploreBtn.addEventListener('click', function() {
            window.location.href = 'guides.php';
        });
    }
    
    // View all guides button
    const viewAllBtn = document.querySelector('.btn-view-all');
    if (viewAllBtn) {
        viewAllBtn.addEventListener('click', function() {
            window.location.href = 'guides.php';
        });
    }
    
    // Add hover effect to guide items
    guideItems.forEach(item => {
        item.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px) scale(1.02)';
        });
        
        item.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });
    
    // Video player enhancement
    const video = document.querySelector('.guide-video');
    if (video) {
        // Add loading state
        video.addEventListener('load', function() {
            this.style.opacity = '1';
        });
        
        // Handle video errors
        video.addEventListener('error', function() {
            this.style.display = 'none';
            const container = this.parentElement;
            container.innerHTML = `
                <div style="background: #000; color: white; padding: 40px; text-align: center; border-radius: 16px;">
                    <i class="bi bi-play-circle" style="font-size: 3rem; margin-bottom: 16px;"></i>
                    <p>Video unavailable. Please check the guide steps below.</p>
                </div>
            `;
        });
    }
    
    // Print functionality
    const printBtn = document.createElement('button');
    printBtn.innerHTML = '<i class="bi bi-printer"></i> Print Guide';
    printBtn.className = 'btn btn-outline-light btn-sm mt-3';
    printBtn.style.cssText = 'position: fixed; bottom: 20px; right: 20px; z-index: 1000;';
    document.body.appendChild(printBtn);
    
    printBtn.addEventListener('click', function() {
        window.print();
    });
    
    // Keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        // Ctrl/Cmd + P for print
        if ((e.ctrlKey || e.metaKey) && e.key === 'p') {
            e.preventDefault();
            window.print();
        }
        
        // Escape to close modals (if any)
        if (e.key === 'Escape') {
            // Close any open modals
        }
    });
    
    // Initialize tooltips if Bootstrap is available
    if (typeof bootstrap !== 'undefined') {
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    }
    
    // Add loading animation to images
    const images = document.querySelectorAll('img');
    images.forEach(img => {
        img.addEventListener('load', function() {
            this.style.animation = 'fadeIn 0.5s ease';
        });
        
        img.addEventListener('error', function() {
            if (!this.hasAttribute('data-fallback')) {
                this.setAttribute('data-fallback', 'true');
                this.src = 'https://via.placeholder.com/300x200?text=Image+Not+Found';
            }
        });
    });
});

// Add CSS animation keyframes
const style = document.createElement('style');
style.textContent = `
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    
    @media print {
        .sidebar-card, .breadcrumb-nav, .video-section, .share-section, .language-toggle {
            display: none !important;
        }
        
        .main-content {
            background: white !important;
            color: black !important;
            box-shadow: none !important;
            border: none !important;
        }
        
        .guide-title, .step-title, .step-title-ur {
            color: black !important;
        }
        
        .step-desc, .step-desc-ur {
            color: #333 !important;
        }
        
        .step-texts {
            grid-template-columns: 1fr !important;
        }
        
        .step-text-en, .step-text-ur {
            display: block !important;
        }
    }
`;
document.head.appendChild(style);
