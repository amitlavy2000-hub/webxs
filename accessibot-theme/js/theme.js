/**
 * AccessiBot Theme JavaScript
 */

(function($) {
    'use strict';

    // Document ready
    $(document).ready(function() {
        
        // Initialize theme functionality
        initAccessibilityTools();
        initFAQ();
        initSmoothScrolling();
        initMobileMenu();
        
    });

    /**
     * Initialize accessibility tools
     */
    function initAccessibilityTools() {
        // Font size adjustment
        window.adjustFontSize = function(direction) {
            const body = document.body;
            const currentSize = parseFloat(getComputedStyle(body).fontSize);
            const newSize = Math.max(12, Math.min(24, currentSize + (direction * 2)));
            body.style.fontSize = newSize + 'px';
            
            // Store preference in localStorage
            localStorage.setItem('accessibot-font-size', newSize);
        };

        // Contrast toggle
        window.toggleContrast = function() {
            document.body.classList.toggle('high-contrast');
            if (document.body.classList.contains('high-contrast')) {
                document.body.style.filter = 'contrast(150%) brightness(1.2)';
                localStorage.setItem('accessibot-high-contrast', 'true');
            } else {
                document.body.style.filter = 'none';
                localStorage.setItem('accessibot-high-contrast', 'false');
            }
        };

        // Read aloud functionality
        window.readAloud = function() {
            if ('speechSynthesis' in window) {
                const text = document.body.innerText;
                const utterance = new SpeechSynthesisUtterance(text);
                utterance.rate = 0.8;
                utterance.pitch = 1;
                speechSynthesis.speak(utterance);
            } else {
                alert('Text-to-speech is not supported in this browser.');
            }
        };

        // Restore user preferences
        restoreAccessibilityPreferences();
    }

    /**
     * Restore accessibility preferences from localStorage
     */
    function restoreAccessibilityPreferences() {
        // Restore font size
        const savedFontSize = localStorage.getItem('accessibot-font-size');
        if (savedFontSize) {
            document.body.style.fontSize = savedFontSize + 'px';
        }

        // Restore contrast setting
        const savedContrast = localStorage.getItem('accessibot-high-contrast');
        if (savedContrast === 'true') {
            document.body.classList.add('high-contrast');
            document.body.style.filter = 'contrast(150%) brightness(1.2)';
        }
    }

    /**
     * Initialize FAQ functionality
     */
    function initFAQ() {
        window.toggleFAQ = function(index) {
            const content = document.getElementById(`faq-content-${index}`);
            const icon = document.getElementById(`faq-icon-${index}`);
            
            if (content && icon) {
                if (content.classList.contains('hidden')) {
                    content.classList.remove('hidden');
                    icon.style.transform = 'rotate(180deg)';
                } else {
                    content.classList.add('hidden');
                    icon.style.transform = 'rotate(0deg)';
                }
            }
        };
    }

    /**
     * Initialize smooth scrolling
     */
    function initSmoothScrolling() {
        $('a[href^="#"]').on('click', function(e) {
            e.preventDefault();
            const target = $(this.getAttribute('href'));
            if (target.length) {
                $('html, body').animate({
                    scrollTop: target.offset().top - 80
                }, 800);
            }
        });
    }

    /**
     * Initialize mobile menu
     */
    function initMobileMenu() {
        $('.mobile-menu-toggle').on('click', function() {
            $('.mobile-menu').toggleClass('hidden');
            $(this).find('i').toggleClass('fa-bars fa-times');
        });

        // Close mobile menu when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.mobile-menu, .mobile-menu-toggle').length) {
                $('.mobile-menu').addClass('hidden');
                $('.mobile-menu-toggle i').removeClass('fa-times').addClass('fa-bars');
            }
        });
    }

    /**
     * Initialize animations on scroll
     */
    function initScrollAnimations() {
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-fade-in');
                }
            });
        }, observerOptions);

        // Observe elements for animation
        $('.feature-card, .testimonial-card, .pricing-card').each(function() {
            observer.observe(this);
        });
    }

    /**
     * Initialize lazy loading for images
     */
    function initLazyLoading() {
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver(function(entries, observer) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        img.src = img.dataset.src;
                        img.classList.remove('lazy');
                        imageObserver.unobserve(img);
                    }
                });
            });

            $('img[data-src]').each(function() {
                imageObserver.observe(this);
            });
        }
    }

    /**
     * Handle form submissions
     */
    function initFormHandling() {
        $('form').on('submit', function(e) {
            e.preventDefault();
            
            const form = $(this);
            const formData = form.serialize();
            const submitButton = form.find('button[type="submit"]');
            const originalText = submitButton.text();
            
            // Show loading state
            submitButton.text('Sending...').prop('disabled', true);
            
            // Simulate form submission (replace with actual AJAX call)
            setTimeout(function() {
                submitButton.text('Sent!').removeClass('bg-indigo-600').addClass('bg-green-600');
                
                setTimeout(function() {
                    submitButton.text(originalText).prop('disabled', false).removeClass('bg-green-600').addClass('bg-indigo-600');
                }, 2000);
            }, 1000);
        });
    }

    // Initialize additional functionality when DOM is ready
    $(document).ready(function() {
        initScrollAnimations();
        initLazyLoading();
        initFormHandling();
    });

    // Handle window resize
    $(window).on('resize', function() {
        // Close mobile menu on resize
        if ($(window).width() > 768) {
            $('.mobile-menu').addClass('hidden');
            $('.mobile-menu-toggle i').removeClass('fa-times').addClass('fa-bars');
        }
    });

})(jQuery);
