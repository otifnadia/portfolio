// Portfolio JavaScript Functionality

document.addEventListener('DOMContentLoaded', function() {
    
    // Typing Effect for Hero Section
    function initTypingEffect() {
        const typingText = document.querySelector('.typing-text');
        const cursor = document.querySelector('.cursor');
        
        if (typingText && cursor) {
            const texts = ['Web Developer', 'Laravel Developer', 'Full Stack Developer', 'PHP Developer'];
            let textIndex = 0;
            let charIndex = 0;
            let isDeleting = false;
            
            function type() {
                const currentText = texts[textIndex];
                
                if (isDeleting) {
                    typingText.textContent = currentText.substring(0, charIndex - 1);
                    charIndex--;
                } else {
                    typingText.textContent = currentText.substring(0, charIndex + 1);
                    charIndex++;
                }
                
                if (!isDeleting && charIndex === currentText.length) {
                    // Pause at end
                    setTimeout(() => {
                        isDeleting = true;
                    }, 2000);
                } else if (isDeleting && charIndex === 0) {
                    isDeleting = false;
                    textIndex = (textIndex + 1) % texts.length;
                }
                
                const speed = isDeleting ? 100 : 150;
                setTimeout(type, speed);
            }
            
            // Start typing effect
            setTimeout(type, 1000);
        }
    }

    // Initialize typing effect
    initTypingEffect();
    
    // Single section view functionality
    function createShowAllButton() {
        const showAllBtn = document.createElement('button');
        showAllBtn.className = 'show-all-btn';
        showAllBtn.textContent = 'Show All Sections';
        showAllBtn.style.display = 'none';
        document.body.appendChild(showAllBtn);
        
        showAllBtn.addEventListener('click', function() {
            showAllSections();
        });
        
        return showAllBtn;
    }
    
    function showSingleSection(targetSection) {
        // Hide all sections
        document.querySelectorAll('section').forEach(section => {
            section.classList.add('hidden');
            section.classList.remove('single-view');
        });
        
        // Show only the target section
        targetSection.classList.remove('hidden');
        targetSection.classList.add('single-view');
        
        // Show the "Show All" button
        const showAllBtn = document.querySelector('.show-all-btn');
        if (showAllBtn) {
            showAllBtn.style.display = 'block';
        }
        
        // Scroll to top
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    }
    
    function showAllSections() {
        // Show all sections
        document.querySelectorAll('section').forEach(section => {
            section.classList.remove('hidden');
            section.classList.remove('single-view');
        });
        
        // Hide the "Show All" button
        const showAllBtn = document.querySelector('.show-all-btn');
        if (showAllBtn) {
            showAllBtn.style.display = 'none';
        }
    }
    
    // Create the show all button
    createShowAllButton();
    
    // Enhanced navigation with single section view
    const navLinks = document.querySelectorAll('.nav-link');
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            
            // Special handling for Home link
            if (targetId === '#home' || targetId === '#') {
                showAllSections();
                // Update navigation active states
                document.querySelectorAll('.nav-link').forEach(navLink => {
                    navLink.classList.remove('active');
                });
                this.classList.add('active');
                return;
            }
            
            const targetSection = document.querySelector(targetId);
            
            if (targetSection) {
                // Show only this section
                showSingleSection(targetSection);
                
                // Update navigation active states
                document.querySelectorAll('.nav-link').forEach(navLink => {
                    navLink.classList.remove('active');
                });
                this.classList.add('active');
            }
        });
    });

    // Enhanced active navigation highlighting with section focus
    window.addEventListener('scroll', function() {
        const sections = document.querySelectorAll('section[id]');
        const navLinks = document.querySelectorAll('.nav-link');
        
        let current = '';
        let currentSection = null;
        
        sections.forEach(section => {
            const sectionTop = section.offsetTop;
            const sectionHeight = section.clientHeight;
            const scrollPosition = window.pageYOffset + 100;
            
            if (scrollPosition >= sectionTop && scrollPosition < sectionTop + sectionHeight) {
                current = section.getAttribute('id');
                currentSection = section;
            }
        });

        // Update navigation links
        navLinks.forEach(link => {
            link.classList.remove('active');
            if (link.getAttribute('href') === `#${current}`) {
                link.classList.add('active');
            }
        });

        // Update hero navigation as well
        const heroNavLinks = document.querySelectorAll('.hero-nav .nav-link');
        heroNavLinks.forEach(link => {
            link.classList.remove('active');
            if (link.getAttribute('href') === `#${current}`) {
                link.classList.add('active');
            }
        });
        
        // Add subtle highlight to current section
        sections.forEach(section => {
            section.classList.remove('in-view');
        });
        
        if (currentSection) {
            currentSection.classList.add('in-view');
        }
    });

    // Navbar background change on scroll
    window.addEventListener('scroll', function() {
        const navbar = document.querySelector('.navbar');
        if (window.scrollY > 100) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });

    // Animate elements on scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('fade-in-up');
            }
        });
    }, observerOptions);

    // Observe all sections and cards
    const animatedElements = document.querySelectorAll('section, .card, .skill-item');
    animatedElements.forEach(el => {
        observer.observe(el);
    });

    // Mobile menu toggle
    const navbarToggler = document.querySelector('.navbar-toggler');
    const navbarCollapse = document.querySelector('.navbar-collapse');
    
    if (navbarToggler && navbarCollapse) {
        navbarToggler.addEventListener('click', function() {
            navbarCollapse.classList.toggle('show');
        });

        // Close mobile menu when clicking on a link
        const mobileNavLinks = document.querySelectorAll('.navbar-nav .nav-link');
        mobileNavLinks.forEach(link => {
            link.addEventListener('click', function() {
                navbarCollapse.classList.remove('show');
            });
        });
    }

    // Skills animation on scroll
    const skillBars = document.querySelectorAll('.progress-bar');
    const skillsObserver = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const progressBar = entry.target;
                const width = progressBar.style.width;
                progressBar.style.width = '0%';
                
                setTimeout(() => {
                    progressBar.style.width = width;
                }, 300);
            }
        });
    }, { threshold: 0.5 });

    skillBars.forEach(bar => {
        skillsObserver.observe(bar);
    });

    // Project card hover effects
    const projectCards = document.querySelectorAll('.project-card');
    projectCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-10px) scale(1.02)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });

    // Project Filtering System
    function initializeProjectFilters() {
        const filterButtons = document.querySelectorAll('.project-filters .btn');
        const projectCards = document.querySelectorAll('.project-card');
        
        filterButtons.forEach(button => {
            button.addEventListener('click', function() {
                // Remove active class from all buttons
                filterButtons.forEach(btn => btn.classList.remove('active'));
                // Add active class to clicked button
                this.classList.add('active');
                
                const filter = this.textContent.toLowerCase();
                
                projectCards.forEach(card => {
                    if (filter === 'all') {
                        card.style.display = 'block';
                        setTimeout(() => {
                            card.style.opacity = '1';
                            card.style.transform = 'scale(1)';
                        }, 100);
                    } else {
                        // Check if project matches filter
                        const projectTitle = card.querySelector('.card-title').textContent.toLowerCase();
                        const techStack = card.querySelector('.tech-stack').textContent.toLowerCase();
                        
                        if (projectTitle.includes(filter) || techStack.includes(filter)) {
                            card.style.display = 'block';
                            setTimeout(() => {
                                card.style.opacity = '1';
                                card.style.transform = 'scale(1)';
                            }, 100);
                        } else {
                            card.style.opacity = '0';
                            card.style.transform = 'scale(0.8)';
                            setTimeout(() => {
                                card.style.display = 'none';
                            }, 300);
                        }
                    }
                });
            });
        });
    }

    // Initialize project filters
    initializeProjectFilters();

    // Back to top button functionality
    function createBackToTopButton() {
        const backToTopBtn = document.createElement('button');
        backToTopBtn.innerHTML = '<i class="fas fa-arrow-up"></i>';
        backToTopBtn.className = 'back-to-top';
        backToTopBtn.style.cssText = `
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, #8b5cf6 0%, #a855f7 100%);
            color: white;
            border: none;
            cursor: pointer;
            display: none;
            z-index: 1000;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(139, 92, 246, 0.3);
        `;

        document.body.appendChild(backToTopBtn);

        // Show/hide button based on scroll position
        window.addEventListener('scroll', function() {
            if (window.scrollY > 300) {
                backToTopBtn.style.display = 'block';
            } else {
                backToTopBtn.style.display = 'none';
            }
        });

        // Scroll to top when clicked
        backToTopBtn.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });

        // Hover effects
        backToTopBtn.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.1)';
            this.style.boxShadow = '0 6px 20px rgba(139, 92, 246, 0.5)';
        });

        backToTopBtn.addEventListener('mouseleave', function() {
            this.style.transform = 'scale(1)';
            this.style.boxShadow = '0 4px 15px rgba(139, 92, 246, 0.3)';
        });
    }

    // Initialize back to top button
    createBackToTopButton();

    // Form validation (if contact form exists)
    const contactForm = document.querySelector('#contact form');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Basic form validation
            const formData = new FormData(this);
            let isValid = true;
            
            formData.forEach((value, key) => {
                if (!value.trim()) {
                    isValid = false;
                    showNotification('Please fill in all fields', 'error');
                }
            });
            
            if (isValid) {
                showNotification('Message sent successfully!', 'success');
                this.reset();
            }
        });
    }

    // Notification system
    function showNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = `notification notification-${type}`;
        notification.textContent = message;
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 20px;
            border-radius: 5px;
            color: white;
            font-weight: 500;
            z-index: 10000;
            transform: translateX(100%);
            transition: transform 0.3s ease;
        `;

        // Set background color based on type
        switch(type) {
            case 'success':
                notification.style.background = '#28a745';
                break;
            case 'error':
                notification.style.background = '#dc3545';
                break;
            default:
                notification.style.background = '#8b5cf6';
        }

        document.body.appendChild(notification);

        // Animate in
        setTimeout(() => {
            notification.style.transform = 'translateX(0)';
        }, 100);

        // Remove after 3 seconds
        setTimeout(() => {
            notification.style.transform = 'translateX(100%)';
            setTimeout(() => {
                document.body.removeChild(notification);
            }, 300);
        }, 3000);
    }

    // Add loading animation
    window.addEventListener('load', function() {
        document.body.classList.add('loaded');
    });

    // Parallax effect for hero section
    window.addEventListener('scroll', function() {
        const scrolled = window.pageYOffset;
        const heroSection = document.querySelector('.hero-section');
        
        if (heroSection) {
            const rate = scrolled * -0.5;
            heroSection.style.transform = `translateY(${rate}px)`;
        }
    });

    // Enhanced scroll animations
    function enhanceScrollAnimations() {
        const elements = document.querySelectorAll('.card, .skill-item, .timeline-item');
        
        const scrollObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('fade-in-up');
                }
            });
        }, { threshold: 0.2 });

        elements.forEach(el => scrollObserver.observe(el));
    }

    // Initialize enhanced scroll animations
    enhanceScrollAnimations();

    // Project card click functionality
    function initializeProjectCardClicks() {
        const projectCards = document.querySelectorAll('.project-card');
        
        projectCards.forEach(card => {
            card.addEventListener('click', function() {
                // Add click animation
                this.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    this.style.transform = 'scale(1)';
                }, 150);
                
                // You can add modal or navigation logic here
                console.log('Project clicked:', this.querySelector('.card-title').textContent);
            });
        });
    }

    // Initialize project card clicks
    initializeProjectCardClicks();

    // Skills progress animation
    function animateSkillsOnScroll() {
        const skillItems = document.querySelectorAll('.skill-item');
        
        const skillsObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const progressBar = entry.target.querySelector('.progress-bar');
                    if (progressBar) {
                        const width = progressBar.style.width;
                        progressBar.style.width = '0%';
                        
                        setTimeout(() => {
                            progressBar.style.width = width;
                        }, 500);
                    }
                }
            });
        }, { threshold: 0.5 });

        skillItems.forEach(item => skillsObserver.observe(item));
    }

    // Initialize skills animation
    animateSkillsOnScroll();

    // Social icon hover effects
    function initializeSocialIcons() {
        const socialIcons = document.querySelectorAll('.social-icon');
        
        socialIcons.forEach(icon => {
            icon.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-3px) scale(1.1)';
            });
            
            icon.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) scale(1)';
            });
        });
    }

    // Initialize social icons
    initializeSocialIcons();

    console.log('Portfolio JavaScript loaded successfully!');
    console.log('Features: Typing effect, project filtering, smooth scrolling, animations, and enhanced interactions');
});
