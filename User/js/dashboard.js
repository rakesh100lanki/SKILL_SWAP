// Dashboard JavaScript functionality

class Dashboard {
    constructor() {
        this.init();
    }

    init() {
        this.setupSidebarNavigation();
        this.setupStatCards();
        this.setupQuickActions();
        this.setupActivityFeed();
        this.setupSessionManagement();
        this.loadUserData();
    }   

    // Sidebar navigation
    setupSidebarNavigation() {
        const sidebarLinks = document.querySelectorAll('.sidebar .nav-link');
        const mainContent = document.querySelector('.main-content');

        sidebarLinks.forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                
                // Update active state
                sidebarLinks.forEach(l => l.classList.remove('active'));
                link.classList.add('active');
                
                // Get section to show
                const section = link.getAttribute('href').substring(1);
                this.showSection(section);
            });
        });

        // Mobile sidebar toggle
        this.setupMobileSidebar();
    }

    setupMobileSidebar() {
        // Add mobile toggle button if not exists
        const navbar = document.querySelector('.navbar-nav');
        if (navbar && window.innerWidth <= 768) {
            const toggleBtn = document.createElement('button');
            toggleBtn.className = 'sidebar-toggle btn btn-outline-primary';
            toggleBtn.innerHTML = '<i class="fas fa-bars"></i>';
            toggleBtn.addEventListener('click', this.toggleMobileSidebar);
            
            const navbarBrand = document.querySelector('.navbar-brand');
            navbarBrand.parentNode.insertBefore(toggleBtn, navbarBrand.nextSibling);
        }

        // Handle window resize
        window.addEventListener('resize', () => {
            const sidebar = document.querySelector('.sidebar');
            if (window.innerWidth > 768) {
                sidebar.classList.remove('show');
            }
        });
    }

    toggleMobileSidebar() {
        const sidebar = document.querySelector('.sidebar');
        sidebar.classList.toggle('show');
    }

    showSection(section) {
        const mainContent = document.querySelector('.main-content');
        
        // Update content based on section
        switch(section) {
            case 'dashboard':
                this.showDashboardContent();
                break;
            case 'my-skills':
                this.showMySkillsContent();
                break;
            case 'learning':
                this.showLearningContent();
                break;
            case 'teaching':
                this.showTeachingContent();
                break;
            case 'messages':
                this.showMessagesContent();
                break;
            case 'calendar':
                this.showCalendarContent();
                break;
            default:
                this.showDashboardContent();
        }
    }

    // Stat cards functionality
    setupStatCards() {
        const statCards = document.querySelectorAll('.stat-card');
        
        statCards.forEach(card => {
            card.addEventListener('click', () => {
                // Add click animation
                card.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    card.style.transform = 'translateY(-2px)';
                }, 150);
            });
        });

        // Animate numbers on load
        this.animateStatNumbers();
    }

    animateStatNumbers() {
        const statNumbers = document.querySelectorAll('.stat-content h3');
        
        statNumbers.forEach(stat => {
            const finalValue = stat.textContent;
            const isNumber = /^\d+/.test(finalValue);
            
            if (isNumber) {
                const number = parseInt(finalValue);
                this.animateNumber(stat, 0, number, 2000);
            }
        });
    }

    animateNumber(element, start, end, duration) {
        const startTime = Date.now();
        const suffix = element.textContent.replace(/[\d.]/g, '');
        
        const animate = () => {
            const elapsed = Date.now() - startTime;
            const progress = Math.min(elapsed / duration, 1);
            
            const current = Math.floor(start + (end - start) * this.easeOutQuart(progress));
            element.textContent = current + suffix;
            
            if (progress < 1) {
                requestAnimationFrame(animate);
            }
        };
        
        animate();
    }

    easeOutQuart(t) {
        return 1 - Math.pow(1 - t, 4);
    }

    // Quick actions
    setupQuickActions() {
        const quickActionButtons = document.querySelectorAll('.card .btn');
        
        quickActionButtons.forEach(button => {
            button.addEventListener('click', (e) => {
                const action = button.textContent.trim();
                this.handleQuickAction(action, button);
            });
        });
    }

    handleQuickAction(action, button) {
        const originalText = button.innerHTML;
        button.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Loading...';
        button.disabled = true;

        // Simulate action processing
        setTimeout(() => {
            switch(action) {
                case 'Add New Skill':
                    this.showAddSkillModal();
                    break;
                case 'Find Skills':
                    window.location.href = 'index.html#skills';
                    break;
                case 'Schedule Session':
                    this.showScheduleModal();
                    break;
                case 'Join Group':
                    this.showJoinGroupModal();
                    break;
            }
            
            button.innerHTML = originalText;
            button.disabled = false;
        }, 1000);
    }

    // Activity feed
    setupActivityFeed() {
        const activityList = document.querySelector('.activity-list');
        
        // Auto-refresh activity feed every 30 seconds
        setInterval(() => {
            this.refreshActivityFeed();
        }, 30000);
    }

    refreshActivityFeed() {
        // Simulate new activity
        const activities = [
            { type: 'message', text: 'New message from John Doe', time: 'Just now', icon: 'envelope', color: 'primary' },
            { type: 'rating', text: 'Received 5-star rating from Alice Smith', time: '5 minutes ago', icon: 'star', color: 'warning' },
            { type: 'session', text: 'Session completed with Bob Johnson', time: '1 hour ago', icon: 'check', color: 'success' }
        ];

        const randomActivity = activities[Math.floor(Math.random() * activities.length)];
        this.addActivityItem(randomActivity);
    }

    addActivityItem(activity) {
        const activityList = document.querySelector('.activity-list');
        const newItem = document.createElement('div');
        newItem.className = 'activity-item';
        newItem.innerHTML = `
            <div class="activity-icon bg-${activity.color}">
                <i class="fas fa-${activity.icon}"></i>
            </div>
            <div class="activity-content">
                <p><strong>${activity.text}</strong></p>
                <small class="text-muted">${activity.time}</small>
            </div>
        `;
        
        activityList.insertBefore(newItem, activityList.firstChild);
        
        // Remove old items if more than 10
        const items = activityList.querySelectorAll('.activity-item');
        if (items.length > 10) {
            items[items.length - 1].remove();
        }
        
        // Animate new item
        newItem.style.opacity = '0';
        newItem.style.transform = 'translateX(-20px)';
        setTimeout(() => {
            newItem.style.transition = 'all 0.3s ease';
            newItem.style.opacity = '1';
            newItem.style.transform = 'translateX(0)';
        }, 100);
    }

    // Session management
    setupSessionManagement() {
        const sessionButtons = document.querySelectorAll('.session-actions .btn');
        
        sessionButtons.forEach(button => {
            button.addEventListener('click', (e) => {
                const action = button.textContent.trim();
                const sessionItem = button.closest('.session-item');
                this.handleSessionAction(action, sessionItem, button);
            });
        });
    }

    handleSessionAction(action, sessionItem, button) {
        const originalText = button.textContent;
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        button.disabled = true;

        setTimeout(() => {
            if (action === 'Join') {
                this.joinSession(sessionItem);
            } else if (action === 'Start') {
                this.startSession(sessionItem);
            }
            
            button.textContent = originalText;
            button.disabled = false;
        }, 1000);
    }

    joinSession(sessionItem) {
        const skillName = sessionItem.querySelector('h6').textContent;
        this.showToast(`Joining session: ${skillName}`, 'info');
        
        // Simulate joining session
        setTimeout(() => {
            this.showToast('Session joined successfully!', 'success');
        }, 2000);
    }

    startSession(sessionItem) {
        const skillName = sessionItem.querySelector('h6').textContent;
        this.showToast(`Starting session: ${skillName}`, 'info');
        
        // Simulate starting session
        setTimeout(() => {
            this.showToast('Session started successfully!', 'success');
        }, 2000);
    }

    // Content sections
    showDashboardContent() {
        // Dashboard is already loaded, just scroll to top
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    showMySkillsContent() {
        // Implementation for my skills section
        this.showToast('My Skills section - Coming soon!', 'info');
    }

   //  showLearningContent() {
        // Implementation for learning section
       // this.showToast('Learning section - Coming soon!', 'info');
    // }

    showTeachingContent() {
        // Implementation for teaching section
        this.showToast('Teaching section - Coming soon!', 'info');
    }

    showMessagesContent() {
        // Implementation for messages section
        this.showToast('Messages section - Coming soon!', 'info');
    }

    showCalendarContent() {
        // Implementation for calendar section
        this.showToast('Calendar section - Coming soon!', 'info');
    }

    // Modal functions
    showAddSkillModal() {
        const modal = this.createModal('Add New Skill', `
            <form id="addSkillForm">
                <div class="mb-3">
                    <label for="skillName" class="form-label">Skill Name</label>
                    <input type="text" class="form-control" id="skillName" required>
                </div>
                <div class="mb-3">
                    <label for="skillCategory" class="form-label">Category</label>
                    <select class="form-select" id="skillCategory" required>
                        <option value="">Choose category...</option>
                        <option value="programming">Programming</option>
                        <option value="design">Design</option>
                        <option value="languages">Languages</option>
                        <option value="music">Music</option>
                        <option value="business">Business</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="skillDescription" class="form-label">Description</label>
                    <textarea class="form-control" id="skillDescription" rows="3" required></textarea>
                </div>
                <div class="mb-3">
                    <label for="skillSeeking" class="form-label">What skill are you looking for in return?</label>
                    <input type="text" class="form-control" id="skillSeeking" required>
                </div>
            </form>
        `, [
            { text: 'Cancel', class: 'btn-secondary', dismiss: true },
            { text: 'Add Skill', class: 'btn-primary', onclick: 'dashboard.submitAddSkill()' }
        ]);
        
        this.showModal(modal);
    }

    showScheduleModal() {
        const modal = this.createModal('Schedule Session', `
            <form id="scheduleForm">
                <div class="mb-3">
                    <label for="sessionTitle" class="form-label">Session Title</label>
                    <input type="text" class="form-control" id="sessionTitle" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="sessionDate" class="form-label">Date</label>
                        <input type="date" class="form-control" id="sessionDate" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="sessionTime" class="form-label">Time</label>
                        <input type="time" class="form-control" id="sessionTime" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="sessionDuration" class="form-label">Duration</label>
                    <select class="form-select" id="sessionDuration" required>
                        <option value="">Select duration...</option>
                        <option value="30">30 minutes</option>
                        <option value="60">1 hour</option>
                        <option value="90">1.5 hours</option>
                        <option value="120">2 hours</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="sessionNotes" class="form-label">Notes</label>
                    <textarea class="form-control" id="sessionNotes" rows="3"></textarea>
                </div>
            </form>
        `, [
            { text: 'Cancel', class: 'btn-secondary', dismiss: true },
            { text: 'Schedule', class: 'btn-primary', onclick: 'dashboard.submitSchedule()' }
        ]);
        
        this.showModal(modal);
    }

    showJoinGroupModal() {
        const modal = this.createModal('Join Study Group', `
            <div class="mb-3">
                <h6>Available Study Groups</h6>
                <div class="list-group">
                    <div class="list-group-item">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">JavaScript Beginners</h6>
                                <p class="mb-1">Learning JavaScript fundamentals together</p>
                                <small>15 members</small>
                            </div>
                            <button class="btn btn-sm btn-outline-primary" onclick="dashboard.joinGroup('javascript-beginners')">Join</button>
                        </div>
                    </div>
                    <div class="list-group-item">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">UI/UX Design</h6>
                                <p class="mb-1">Sharing design tips and feedback</p>
                                <small>23 members</small>
                            </div>
                            <button class="btn btn-sm btn-outline-primary" onclick="dashboard.joinGroup('uiux-design')">Join</button>
                        </div>
                    </div>
                    <div class="list-group-item">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">Spanish Conversation</h6>
                                <p class="mb-1">Practice Spanish with native speakers</p>
                                <small>8 members</small>
                            </div>
                            <button class="btn btn-sm btn-outline-primary" onclick="dashboard.joinGroup('spanish-conversation')">Join</button>
                        </div>
                    </div>
                </div>
            </div>
        `, [
            { text: 'Close', class: 'btn-secondary', dismiss: true }
        ]);
        
        this.showModal(modal);
    }

    // Form submission handlers
    submitAddSkill() {
        const form = document.getElementById('addSkillForm');
        if (form.checkValidity()) {
            this.showToast('Skill added successfully!', 'success');
            this.closeCurrentModal();
        } else {
            form.reportValidity();
        }
    }

    submitSchedule() {
        const form = document.getElementById('scheduleForm');
        if (form.checkValidity()) {
            this.showToast('Session scheduled successfully!', 'success');
            this.closeCurrentModal();
        } else {
            form.reportValidity();
        }
    }

    joinGroup(groupId) {
        this.showToast(`Joined study group successfully!`, 'success');
        this.closeCurrentModal();
    }

    // Modal utilities
    createModal(title, body, buttons = []) {
        const modal = document.createElement('div');
        modal.className = 'modal fade';
        modal.innerHTML = `
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">${title}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        ${body}
                    </div>
                    <div class="modal-footer">
                        ${buttons.map(btn => `
                            <button type="button" class="btn ${btn.class}" 
                                ${btn.dismiss ? 'data-bs-dismiss="modal"' : ''} 
                                ${btn.onclick ? `onclick="${btn.onclick}"` : ''}>
                                ${btn.text}
                            </button>
                        `).join('')}
                    </div>
                </div>
            </div>
        `;
        return modal;
    }

    showModal(modal) {
        document.body.appendChild(modal);
        const bsModal = new bootstrap.Modal(modal);
        bsModal.show();
        
        modal.addEventListener('hidden.bs.modal', () => {
            modal.remove();
        });
        
        this.currentModal = bsModal;
    }

    closeCurrentModal() {
        if (this.currentModal) {
            this.currentModal.hide();
        }
    }

    // Load user data
    loadUserData() {
        // Simulate loading user data
        const userData = JSON.parse(localStorage.getItem('userData') || sessionStorage.getItem('userData') || '{}');
        
        if (userData.name) {
            const nameElements = document.querySelectorAll('[data-user-name]');
            nameElements.forEach(element => {
                element.textContent = userData.name;
            });
        }
    }

    // Utility functions
    showToast(message, type = 'info') {
        // Use the same toast function from main.js
        if (window.skillSwap && window.skillSwap.showToast) {
            window.skillSwap.showToast(message, type);
        } else {
            // Fallback simple alert
            alert(message);
        }
    }
}

// Initialize dashboard when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    window.dashboard = new Dashboard();
});

// Export for use in other files
if (typeof module !== 'undefined' && module.exports) {
    module.exports = Dashboard;
}