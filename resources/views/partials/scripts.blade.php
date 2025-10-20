<script>
class NavigationManager {
    constructor() {
        this.sections = document.querySelectorAll('section[id]');
        this.navItems = document.querySelectorAll('.nav-item');
        this.mobileMenuButton = document.getElementById('mobileMenuButton');
        this.sidebar = document.getElementById('sidebar');
        this.init();
    }

    init() {
        // Smooth scroll navigation
        this.navItems.forEach(item => {
            item.addEventListener('click', (e) => {
                e.preventDefault();
                const targetId = item.getAttribute('href').substring(1);
                this.scrollToSection(targetId);
                this.setActiveItem(item);
                
                // Close mobile menu after click
                if (window.innerWidth < 1024) {
                    this.sidebar.classList.add('-translate-x-full');
                }
            });
        });

        // Scroll spy for active states
        window.addEventListener('scroll', () => {
            this.updateActiveState();
        }, { passive: true });

        // Mobile menu toggle
        if (this.mobileMenuButton) {
            this.mobileMenuButton.addEventListener('click', () => {
                this.sidebar.classList.toggle('-translate-x-full');
            });
        }

        // Close mobile menu when clicking outside
        document.addEventListener('click', (e) => {
            if (window.innerWidth < 1024 && 
                !this.sidebar.contains(e.target) && 
                !this.mobileMenuButton.contains(e.target)) {
                this.sidebar.classList.add('-translate-x-full');
            }
        });

        // MARQUEE FALLBACK - Jika CSS animation tidak bekerja
        this.initMarqueeFallback();

        // Initial active state
        this.updateActiveState();
    }

    initMarqueeFallback() {
        const marqueeContent = document.querySelector('.marquee-content');
        if (marqueeContent && !this.isAnimationSupported()) {
            console.log('CSS animation tidak supported, menggunakan JavaScript fallback');
            this.startJavaScriptMarquee();
        }
    }

    isAnimationSupported() {
        const animation = document.createElement('div').style;
        return 'animation' in animation || 'webkitAnimation' in animation;
    }

    startJavaScriptMarquee() {
        const marqueeContent = document.querySelector('.marquee-content');
        if (!marqueeContent) return;

        let position = 0;
        const speed = 1; // pixels per frame
        const container = marqueeContent.parentElement;
        
        function animate() {
            position -= speed;
            if (position <= -marqueeContent.scrollWidth / 2) {
                position = 0;
            }
            marqueeContent.style.transform = `translateX(${position}px)`;
            requestAnimationFrame(animate);
        }
        
        animate();
    }

    scrollToSection(sectionId) {
        const targetSection = document.getElementById(sectionId);
        if (targetSection) {
            const offsetTop = targetSection.offsetTop - 80;
            window.scrollTo({
                top: offsetTop,
                behavior: 'smooth'
            });
        }
    }

    setActiveItem(clickedItem) {
        // Remove all active classes
        this.navItems.forEach(item => {
            item.classList.remove('active', 'bg-primary-50', 'text-primary', 'border-l-4', 'border-secondary');
            item.classList.add('text-gray-700', 'hover:bg-gray-100');
        });

        // Add active class to clicked item
        clickedItem.classList.add('active', 'bg-primary-50', 'text-primary', 'border-l-4', 'border-secondary');
        clickedItem.classList.remove('text-gray-700', 'hover:bg-gray-100');
    }

    updateActiveState() {
        let currentSection = '';
        const scrollPosition = window.scrollY + 100;

        this.sections.forEach(section => {
            const sectionTop = section.offsetTop;
            const sectionHeight = section.offsetHeight;
            
            if (scrollPosition >= sectionTop && scrollPosition < sectionTop + sectionHeight) {
                currentSection = section.getAttribute('id');
            }
        });

        // Update active nav item
        this.navItems.forEach(item => {
            const href = item.getAttribute('href').substring(1);
            if (href === currentSection) {
                item.classList.add('active', 'bg-primary-50', 'text-primary', 'border-l-4', 'border-secondary');
                item.classList.remove('text-gray-700', 'hover:bg-gray-100');
            } else {
                item.classList.remove('active', 'bg-primary-50', 'text-primary', 'border-l-4', 'border-secondary');
                item.classList.add('text-gray-700', 'hover:bg-gray-100');
            }
        });
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    new NavigationManager();
    
    // Add loading animation untuk product cards
    const productCards = document.querySelectorAll('.product-card');
    productCards.forEach((card, index) => {
        card.style.animationDelay = `${index * 0.1}s`;
    });
});

// Handle responsive behavior
window.addEventListener('resize', function() {
    if (window.innerWidth >= 1024) {
        document.getElementById('sidebar').classList.remove('-translate-x-full');
    } else {
        document.getElementById('sidebar').classList.add('-translate-x-full');
    }
});
</script>