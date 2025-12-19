// Handle Edit and Delete button clicks on the dashboard
// Temporary fix - add null check
function handleConnect(userId, userName) {
    try {
        // Your existing connect logic...
        
        // Fix the problematic line:
        const notificationBadge = document.getElementById('notificationBadge');
        if (notificationBadge) {
            const currentCount = parseInt(notificationBadge.textContent) || 0;
            notificationBadge.textContent = currentCount + 1;
        }
        
    } catch (error) {
        console.log('Connect handled, proceeding to profile...');
        // Allow the default link behavior to continue
        return true;
    }
}
    document.querySelectorAll('.btn-outline-secondary').forEach(button => {
        button.addEventListener('click', function(e) {
            alert('Editing this skill... (Functionality not yet implemented)');
        });
    });

    document.querySelectorAll('.btn-danger').forEach(button => {
        button.addEventListener('click', function(e) {
            if (confirm('Are you sure you want to delete this skill?')) {
                alert('Skill deleted successfully!');
                // In a real project, you would remove the card from the DOM
                // For now, this alert is sufficient.
            }
        });
    });
// Main JavaScript functionality for SkillSwap platform

class SkillSwap {
    constructor() {
        this.init();
    }

    init() {
        this.setupNavigation();
        this.setupSearch();
        this.setupSkillCards();
        this.setupScrollEffects();
        this.setupAnimations();
    }

    // Navigation functionality
    setupNavigation() {
        const navbar = document.getElementById('navbar');
        const navbarToggler = document.querySelector('.navbar-toggler');
        const navbarCollapse = document.querySelector('.navbar-collapse');

        // Navbar scroll effect
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    const offsetTop = target.offsetTop - 80;
                    window.scrollTo({
                        top: offsetTop,
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Close mobile menu when clicking on a link
        document.querySelectorAll('.navbar-nav .nav-link').forEach(link => {
            link.addEventListener('click', () => {
                if (navbarCollapse.classList.contains('show')) {
                    navbarToggler.click();
                }
            });
        });
    }

    // Search functionality
    setupSearch() {
        const searchInput = document.getElementById('skillSearch');
        const categoryFilter = document.getElementById('categoryFilter');
        const searchBtn = document.getElementById('searchBtn');
        const skillsGrid = document.getElementById('skillsGrid');

        if (searchBtn) {
            searchBtn.addEventListener('click', () => {
                this.performSearch();
            });
        }

        if (searchInput) {
            searchInput.addEventListener('keypress', (e) => {
                if (e.key === 'Enter') {
                    this.performSearch();
                }
            });
        }

        if (categoryFilter) {
            categoryFilter.addEventListener('change', () => {
                this.performSearch();
            });
        }
    }

    performSearch() {
        const searchTerm = document.getElementById('skillSearch')?.value.toLowerCase() || '';
        const category = document.getElementById('categoryFilter')?.value || '';
        const skillCards = document.querySelectorAll('[data-category]');

        skillCards.forEach(card => {
            const cardCategory = card.getAttribute('data-category');
            const cardText = card.textContent.toLowerCase();
            
            const matchesSearch = !searchTerm || cardText.includes(searchTerm);
            const matchesCategory = !category || cardCategory === category;
            
            if (matchesSearch && matchesCategory) {
                card.style.display = 'block';
                card.classList.add('animate-fade-in-up');
            } else {
                card.style.display = 'none';
            }
        });
    }

    // Skill card functionality
    setupSkillCards() {
        const skillCards = document.querySelectorAll('.skill-card');
        const loadMoreBtn = document.getElementById('loadMoreSkills');

        // Add hover effects to skill cards
        skillCards.forEach(card => {
            card.addEventListener('mouseenter', () => {
                card.style.transform = 'translateY(-5px)';
            });

            card.addEventListener('mouseleave', () => {
                card.style.transform = 'translateY(0)';
            });

            // Connect button functionality
            const connectBtn = card.querySelector('.btn');
            if (connectBtn) {
                connectBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    this.handleConnect(card);
                });
            }
        });

        // Load more skills functionality
        if (loadMoreBtn) {
            loadMoreBtn.addEventListener('click', () => {
                this.loadMoreSkills();
            });
        }
    }
    

    handleConnect(skillCard) {
        const userName = skillCard.querySelector('.user-info h5').textContent;
        const skillName = skillCard.querySelector('.skill-content h4').textContent;
        
        // Show connection modal or redirect to login
        if (this.isUserLoggedIn()) {
            this.showConnectionModal(userName, skillName);
        } else {
            this.showLoginPrompt();
        }
    }

    showConnectionModal(userName, skillName) {
        // Create and show modal
        const modal = document.createElement('div');
        modal.className = 'modal fade';
        modal.id = 'connectionModal';
        modal.innerHTML = `
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Connect with ${userName}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p>You're about to connect with ${userName} to learn <strong>${skillName}</strong>.</p>
                        <div class="mb-3">
                            <label for="message" class="form-label">Send a message:</label>
                            <textarea class="form-control" id="message" rows="3" placeholder="Hi ${userName}, I'm interested in learning ${skillName}..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-primary" onclick="skillSwap.sendConnectionRequest()">Send Request</button>
                    </div>
                </div>
            </div>
        `;
        
        document.body.appendChild(modal);
        const bsModal = new bootstrap.Modal(modal);
        bsModal.show();
        
        // Remove modal from DOM when hidden
        modal.addEventListener('hidden.bs.modal', () => {
            modal.remove();
        });
    }

    showLoginPrompt() {
        const modal = document.createElement('div');
        modal.className = 'modal fade';
        modal.id = 'loginPromptModal';
        modal.innerHTML = `
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Login Required</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p>You need to be logged in to connect with other users.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <a href="login.html" class="btn btn-primary">Login</a>
                        <a href="signup.html" class="btn btn-outline-primary">Sign Up</a>
                    </div>
                </div>
            </div>
        `;
        
        document.body.appendChild(modal);
        const bsModal = new bootstrap.Modal(modal);
        bsModal.show();
        
        modal.addEventListener('hidden.bs.modal', () => {
            modal.remove();
        });
    }

    sendConnectionRequest() {
        // Simulate sending connection request
        const message = document.getElementById('message').value;
        
        // Close the modal
        const modalElement = document.getElementById('connectionModal');
        const modal = bootstrap.Modal.getInstance(modalElement);
        modal.hide();
        
        // Show success message
        this.showToast('Connection request sent successfully!', 'success');
    }

    loadMoreSkills() {
        const skillsGrid = document.getElementById('skillsGrid');
        const loadMoreBtn = document.getElementById('loadMoreSkills');
        
        // Simulate loading more skills
        const newSkills = this.generateSkillCards(6);
        newSkills.forEach(skillHTML => {
            const div = document.createElement('div');
            div.className = 'col-lg-4 col-md-6';
            div.innerHTML = skillHTML;
            skillsGrid.appendChild(div);
        });
        
        // Add animations to new cards
        setTimeout(() => {
            const newCards = skillsGrid.querySelectorAll('.col-lg-4:nth-last-child(-n+6)');
            newCards.forEach((card, index) => {
                setTimeout(() => {
                    card.classList.add('animate-fade-in-up');
                }, index * 100);
            });
        }, 100);
        
        this.showToast('Loaded 6 more skills!', 'info');
    }

    generateSkillCards(count) {
        const skills = [
            { name: 'Python Programming', user: 'David Wilson', rating: '4.8', category: 'programming', seeking: 'Data Science' },
            { name: 'Digital Marketing', user: 'Lisa Zhang', rating: '4.9', category: 'business', seeking: 'Web Development' },
            { name: 'French Conversation', user: 'Marie Dubois', rating: '5.0', category: 'languages', seeking: 'English' },
            { name: 'Guitar Lessons', user: 'Carlos Rodriguez', rating: '4.7', category: 'music', seeking: 'Piano' },
            { name: 'Photography', user: 'Anna Johnson', rating: '4.8', category: 'design', seeking: 'Video Editing' },
            { name: 'Yoga Instruction', user: 'Priya Sharma', rating: '4.9', category: 'fitness', seeking: 'Meditation' }
        ];
        
        return skills.slice(0, count).map(skill => `
            <div class="skill-card" data-category="${skill.category}">
                <div class="skill-header">
                    <div class="user-avatar">
                        <img src="https://images.pexels.com/photos/1181686/pexels-photo-1181686.jpeg?auto=compress&cs=tinysrgb&w=100" alt="${skill.user}">
                    </div>
                    <div class="user-info">
                        <h5>${skill.user}</h5>
                        <div class="rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <span>${skill.rating}</span>
                        </div>
                    </div>
                </div>
                <div class="skill-content">
                    <h4>${skill.name}</h4>
                    <p>Professional instruction in ${skill.name.toLowerCase()} with personalized approach.</p>
                    <div class="skill-tags">
                        <span class="skill-tag">${skill.category}</span>
                        <span class="skill-tag">Expert</span>
                    </div>
                </div>
                <div class="skill-footer">
                    <div class="skill-exchange">
                        <span class="exchange-label">Looking for:</span>
                        <span class="exchange-skill">${skill.seeking}</span>
                    </div>
                    <button class="btn btn-primary btn-sm">Connect</button>
                </div>
            </div>
        `);
    }

    // Scroll effects
    setupScrollEffects() {
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-fade-in-up');
                }
            });
        }, observerOptions);

        // Observe all animatable elements
        document.querySelectorAll('.category-card, .skill-card, .community-card, .stat-item').forEach(el => {
            observer.observe(el);
        });
    }

    // Animation setup
    setupAnimations() {
        // Add staggered animations to skill cards
        const skillCards = document.querySelectorAll('.skill-card');
        skillCards.forEach((card, index) => {
            card.style.animationDelay = `${index * 0.1}s`;
        });

        // Add parallax effect to hero section
        window.addEventListener('scroll', () => {
            const scrolled = window.pageYOffset;
            const heroImage = document.querySelector('.hero-image img');
            if (heroImage) {
                heroImage.style.transform = `translateY(${scrolled * 0.1}px)`;
            }
        });
    }

    // Utility functions
    isUserLoggedIn() {
        // Check if user is logged in (implement your logic here)
        return localStorage.getItem('userToken') !== null;
    }

    showToast(message, type = 'info') {
        const toast = document.createElement('div');
        toast.className = `toast-notification toast-${type}`;
        toast.innerHTML = `
            <div class="toast-content">
                <i class="fas fa-${this.getToastIcon(type)} me-2"></i>
                <span>${message}</span>
            </div>
            <button class="toast-close" onclick="this.parentElement.remove()">
                <i class="fas fa-times"></i>
            </button>
        `;

        // Add toast styles if not already added
        if (!document.getElementById('toast-styles')) {
            const styles = document.createElement('style');
            styles.id = 'toast-styles';
            styles.textContent = `
                .toast-notification {
                    position: fixed;
                    top: 20px;
                    right: 20px;
                    background: white;
                    padding: 1rem 1.5rem;
                    border-radius: 12px;
                    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
                    z-index: 1000;
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                    min-width: 300px;
                    border-left: 4px solid;
                    animation: slideInRight 0.3s ease-out;
                }
                .toast-success { border-left-color: var(--success-color); }
                .toast-error { border-left-color: var(--error-color); }
                .toast-warning { border-left-color: var(--warning-color); }
                .toast-info { border-left-color: var(--secondary-color); }
                .toast-close {
                    background: none;
                    border: none;
                    color: var(--gray-500);
                    cursor: pointer;
                    padding: 0;
                    margin-left: 1rem;
                }
                @keyframes slideInRight {
                    from { transform: translateX(100%); opacity: 0; }
                    to { transform: translateX(0); opacity: 1; }
                }
            `;
            document.head.appendChild(styles);
        }

        document.body.appendChild(toast);

        // Auto-remove after 5 seconds
        setTimeout(() => {
            if (toast.parentElement) {
                toast.remove();
            }
        }, 5000);
    }

    getToastIcon(type) {
        const icons = {
            success: 'check-circle',
            error: 'exclamation-circle',
            warning: 'exclamation-triangle',
            info: 'info-circle'
        };
        return icons[type] || 'info-circle';
    }
}

// Initialize the application when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    window.skillSwap = new SkillSwap();
});

// Export for use in other files
if (typeof module !== 'undefined' && module.exports) {
    module.exports = SkillSwap;
}