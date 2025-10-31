/* Custom JavaScript for Industrio Template */

(function($) {
    'use strict';

    // Document Ready
    $(document).ready(function() {
        
        // Initialize all functions
        initializeWOW();
        initializeSmoothScrolling();
        initializeHeaderScroll();
        initializeCounters();
        initializeCarousels();
        initializePopups();
        initializeProjectHovers();
        initializeForms();
        initializeBackToTop();
        initializeNavigation();
        initializePreloader();
        
    });

    // Window Load
    $(window).on('load', function() {
        hidePreloader();
        initializeAnimations();
    });

    // Initialize WOW.js for scroll animations
    function initializeWOW() {
        if (typeof WOW !== 'undefined') {
            new WOW({
                boxClass: 'wow',
                animateClass: 'animated',
                offset: 0,
                mobile: true,
                live: true,
                callback: function(box) {
                    // Animation callback
                },
                scrollContainer: null
            }).init();
        }
    }

    // Smooth scrolling for anchor links
    function initializeSmoothScrolling() {
        $('a[href^="#"]').on('click', function(event) {
            var target = $(this.getAttribute('href'));
            if (target.length) {
                event.preventDefault();
                var headerHeight = $('.main-header').outerHeight() || 70;
                $('html, body').stop().animate({
                    scrollTop: target.offset().top - headerHeight
                }, 1000, 'easeInOutExpo');
            }
        });
    }

    // Header scroll effects
    function initializeHeaderScroll() {
        $(window).on('scroll', function() {
            var scrollTop = $(this).scrollTop();
            var header = $('.main-header');
            var backToTop = $('.back-to-top');

            if (scrollTop > 100) {
                header.addClass('scrolled');
                backToTop.addClass('show');
            } else {
                header.removeClass('scrolled');
                backToTop.removeClass('show');
            }

            // Parallax effect for hero section
            if (scrollTop < $(window).height()) {
                $('.slide-item').css('transform', 'translateY(' + scrollTop * 0.5 + 'px)');
            }
        });
    }

    // Animated counters
    function initializeCounters() {
        $('.counter-number').each(function() {
            var $this = $(this);
            var countTo = parseInt($this.attr('data-count'));
            
            // Use Intersection Observer for better performance
            if ('IntersectionObserver' in window) {
                var observer = new IntersectionObserver(function(entries) {
                    entries.forEach(function(entry) {
                        if (entry.isIntersecting) {
                            animateCounter($this, countTo);
                            observer.unobserve(entry.target);
                        }
                    });
                });
                observer.observe($this[0]);
            } else {
                // Fallback for older browsers
                $(window).on('scroll', function() {
                    if (isElementInViewport($this[0])) {
                        animateCounter($this, countTo);
                    }
                });
            }
        });
    }

    // Counter animation function
    function animateCounter($element, countTo) {
        $({ countNum: 0 }).animate({
            countNum: countTo
        }, {
            duration: 2500,
            easing: 'easeInOutQuart',
            step: function() {
                $element.text(Math.floor(this.countNum));
            },
            complete: function() {
                $element.text(countTo);
            }
        });
    }

    // Initialize carousels
    function initializeCarousels() {
        // Testimonials carousel
        $('.testimonials-carousel').owlCarousel({
            loop: true,
            margin: 30,
            nav: false,
            dots: true,
            autoplay: true,
            autoplayTimeout: 6000,
            autoplayHoverPause: true,
            smartSpeed: 1000,
            responsive: {
                0: {
                    items: 1
                },
                768: {
                    items: 2
                },
                1000: {
                    items: 3
                }
            }
        });

        // Projects carousel (if needed)
        $('.projects-carousel').owlCarousel({
            loop: true,
            margin: 30,
            nav: true,
            dots: false,
            autoplay: false,
            smartSpeed: 800,
            navText: ['<i class="fa fa-angle-left"></i>', '<i class="fa fa-angle-right"></i>'],
            responsive: {
                0: {
                    items: 1
                },
                768: {
                    items: 2
                },
                1000: {
                    items: 3
                }
            }
        });
    }

    // Initialize popups
    function initializePopups() {
        // Video popup
        $('.popup-youtube, .popup-vimeo').magnificPopup({
            type: 'iframe',
            mainClass: 'mfp-fade',
            removalDelay: 160,
            preloader: false,
            fixedContentPos: false,
            iframe: {
                markup: '<div class="mfp-iframe-scaler">' +
                        '<div class="mfp-close"></div>' +
                        '<iframe class="mfp-iframe" frameborder="0" allowfullscreen></iframe>' +
                        '</div>',
                patterns: {
                    youtube: {
                        index: 'youtube.com/',
                        id: 'v=',
                        src: 'https://www.youtube.com/embed/%id%?autoplay=1'
                    },
                    vimeo: {
                        index: 'vimeo.com/',
                        id: '/',
                        src: 'https://player.vimeo.com/video/%id%?autoplay=1'
                    }
                },
                srcAction: 'iframe_src'
            }
        });

        // Image popup
        $('.popup-image').magnificPopup({
            type: 'image',
            mainClass: 'mfp-fade',
            gallery: {
                enabled: true
            }
        });
    }

    // Project hover effects
    function initializeProjectHovers() {
        $('.project-item').hover(
            function() {
                $(this).find('.project-overlay').stop().fadeIn(300);
                $(this).find('img').addClass('scaled');
            },
            function() {
                $(this).find('.project-overlay').stop().fadeOut(300);
                $(this).find('img').removeClass('scaled');
            }
        );

        // Service card hover effects
        $('.service-card').hover(
            function() {
                $(this).addClass('hovered');
            },
            function() {
                $(this).removeClass('hovered');
            }
        );
    }

    // Form handling
    function initializeForms() {
        // Newsletter form
        $('.newsletter-form').on('submit', function(e) {
            e.preventDefault();
            var email = $(this).find('input[type="email"]').val();
            var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            
            if (email && emailRegex.test(email)) {
                // Show success message
                showNotification('¡Gracias por suscribirte! Te mantendremos informado.', 'success');
                $(this).find('input[type="email"]').val('');
            } else {
                showNotification('Por favor, ingresa un email válido.', 'error');
            }
        });

        // Contact form (if exists)
        $('.contact-form').on('submit', function(e) {
            e.preventDefault();
            var form = $(this);
            var formData = new FormData(this);
            
            // Basic validation
            var isValid = true;
            form.find('input[required], textarea[required]').each(function() {
                if (!$(this).val().trim()) {
                    isValid = false;
                    $(this).addClass('error');
                } else {
                    $(this).removeClass('error');
                }
            });

            if (isValid) {
                showNotification('Mensaje enviado correctamente. Te contactaremos pronto.', 'success');
                form[0].reset();
            } else {
                showNotification('Por favor, completa todos los campos requeridos.', 'error');
            }
        });
    }

    // Back to top functionality
    function initializeBackToTop() {
        $('.back-to-top').on('click', function(e) {
            e.preventDefault();
            $('html, body').animate({
                scrollTop: 0
            }, 1000, 'easeInOutExpo');
        });
    }

    // Navigation functionality
    function initializeNavigation() {
        // Mobile menu toggle
        $('.navbar-toggler').on('click', function() {
            $(this).toggleClass('active');
            $('.navbar-collapse').toggleClass('show');
        });

        // Close mobile menu when clicking on a link
        $('.navbar-nav .nav-link').on('click', function() {
            if ($(window).width() < 992) {
                $('.navbar-collapse').removeClass('show');
                $('.navbar-toggler').removeClass('active');
            }
        });

        // Active menu item
        $(window).on('scroll', function() {
            var scrollPos = $(window).scrollTop() + 100;
            $('.navbar-nav .nav-link').each(function() {
                var currLink = $(this);
                var refElement = $(currLink.attr('href'));
                if (refElement.length && refElement.position().top <= scrollPos && refElement.position().top + refElement.height() > scrollPos) {
                    $('.navbar-nav .nav-link').removeClass('active');
                    currLink.addClass('active');
                }
            });
        });
    }

    // Preloader
    function initializePreloader() {
        if ($('.preloader').length) {
            $('.preloader').fadeIn();
        }
    }

    function hidePreloader() {
        if ($('.preloader').length) {
            $('.preloader').fadeOut(500);
        }
    }

    // Initialize animations on load
    function initializeAnimations() {
        // Fade in elements
        $('.loading').each(function(index) {
            $(this).delay(index * 100).queue(function() {
                $(this).addClass('loaded').dequeue();
            });
        });

        // Stagger animations for service cards
        $('.service-card').each(function(index) {
            $(this).css('animation-delay', (index * 0.2) + 's');
        });
    }

    // Utility functions
    function isElementInViewport(el) {
        var rect = el.getBoundingClientRect();
        return (
            rect.top >= 0 &&
            rect.left >= 0 &&
            rect.bottom <= (window.innerHeight || document.documentElement.clientHeight) &&
            rect.right <= (window.innerWidth || document.documentElement.clientWidth)
        );
    }

    function showNotification(message, type) {
        var notification = $('<div class="notification notification-' + type + '">' + message + '</div>');
        $('body').append(notification);
        
        setTimeout(function() {
            notification.addClass('show');
        }, 100);

        setTimeout(function() {
            notification.removeClass('show');
            setTimeout(function() {
                notification.remove();
            }, 300);
        }, 3000);
    }

    // Lazy loading for images
    function initializeLazyLoading() {
        if ('IntersectionObserver' in window) {
            var imageObserver = new IntersectionObserver(function(entries, observer) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        var img = entry.target;
                        img.src = img.dataset.src;
                        img.classList.remove('lazy');
                        imageObserver.unobserve(img);
                    }
                });
            });

            document.querySelectorAll('img[data-src]').forEach(function(img) {
                imageObserver.observe(img);
            });
        }
    }

    // Scroll reveal animations
    function initializeScrollReveal() {
        if (typeof ScrollReveal !== 'undefined') {
            var sr = ScrollReveal({
                origin: 'bottom',
                distance: '60px',
                duration: 1000,
                delay: 100,
                easing: 'ease-in-out'
            });

            sr.reveal('.service-card', { interval: 200 });
            sr.reveal('.team-member', { interval: 200 });
            sr.reveal('.project-item', { interval: 200 });
            sr.reveal('.counter-item', { interval: 100 });
        }
    }

    // Particle background (optional)
    function initializeParticles() {
        if (typeof particlesJS !== 'undefined' && $('#particles-js').length) {
            particlesJS('particles-js', {
                particles: {
                    number: { value: 80 },
                    color: { value: '#ff5e14' },
                    shape: { type: 'circle' },
                    opacity: { value: 0.5 },
                    size: { value: 3 },
                    line_linked: {
                        enable: true,
                        distance: 150,
                        color: '#ff5e14',
                        opacity: 0.4,
                        width: 1
                    },
                    move: {
                        enable: true,
                        speed: 6
                    }
                },
                interactivity: {
                    detect_on: 'canvas',
                    events: {
                        onhover: { enable: true, mode: 'repulse' },
                        onclick: { enable: true, mode: 'push' }
                    }
                }
            });
        }
    }

    // Window resize handler
    $(window).on('resize', function() {
        // Recalculate heights and positions if needed
        setTimeout(function() {
            if ($('.testimonials-carousel').length) {
                $('.testimonials-carousel').trigger('refresh.owl.carousel');
            }
        }, 100);
    });

    // Keyboard navigation
    $(document).on('keydown', function(e) {
        // ESC key to close modals
        if (e.keyCode === 27) {
            $.magnificPopup.close();
        }
    });

    // Performance optimization
    var ticking = false;
    function requestTick() {
        if (!ticking) {
            requestAnimationFrame(updateAnimations);
            ticking = true;
        }
    }

    function updateAnimations() {
        // Update scroll-based animations here
        ticking = false;
    }

    $(window).on('scroll', requestTick);

})(jQuery);

// Additional CSS for notifications
var notificationCSS = `
<style>
.notification {
    position: fixed;
    top: 20px;
    right: 20px;
    padding: 15px 25px;
    border-radius: 5px;
    color: white;
    font-weight: 500;
    z-index: 9999;
    transform: translateX(400px);
    transition: transform 0.3s ease;
    max-width: 300px;
}

.notification.show {
    transform: translateX(0);
}

.notification-success {
    background: #28a745;
}

.notification-error {
    background: #dc3545;
}

.notification-info {
    background: #17a2b8;
}

.notification-warning {
    background: #ffc107;
    color: #333;
}

.project-image img.scaled {
    transform: scale(1.1);
}

.service-card.hovered {
    transform: translateY(-15px);
    box-shadow: 0 15px 40px rgba(0,0,0,0.15);
}

.navbar-nav .nav-link.active {
    color: #ff5e14 !important;
}

.navbar-nav .nav-link.active::after {
    width: 100%;
}

.preloader {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: #fff;
    z-index: 9999;
    display: flex;
    align-items: center;
    justify-content: center;
}

.preloader .spinner {
    width: 50px;
    height: 50px;
    border: 3px solid #f3f3f3;
    border-top: 3px solid #ff5e14;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

.error {
    border-color: #dc3545 !important;
}
</style>
`;

// Inject notification CSS
$('head').append(notificationCSS);