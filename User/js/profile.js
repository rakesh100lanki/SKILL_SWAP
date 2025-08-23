// Profile Page JavaScript

// Profile data (in a real application, this would come from your backend/database)
const profileData = {
    id: 1,
    name: 'Sarah Chen',
    avatar: 'https://images.pexels.com/photos/774909/pexels-photo-774909.jpeg?auto=compress&cs=tinysrgb&w=400',
    location: 'San Francisco, CA',
    joinDate: 'March 2024',
    rating: 4.8,
    totalSwaps: 12,
    completedSwaps: 10,
    bio: 'Passionate about learning and sharing knowledge. I love connecting with others and exchanging skills that help us all grow together. Always excited to meet new people and discover new perspectives through skill sharing.',
    skillsOffered: [
        { name: 'Web Development', level: 'Expert', category: 'Technology' },
        { name: 'UI/UX Design', level: 'Intermediate', category: 'Design' },
        { name: 'Photography', level: 'Expert', category: 'Creative' },
        { name: 'Digital Marketing', level: 'Intermediate', category: 'Marketing' }
    ],
    skillsWanted: [
        { name: 'Spanish Language', level: 'Beginner', category: 'Language' },
        { name: 'Guitar Playing', level: 'Beginner', category: 'Music' },
        { name: 'Cooking', level: 'Intermediate', category: 'Lifestyle' },
        { name: 'Yoga', level: 'Beginner', category: 'Wellness' }
    ],
    swapHistory: [
        {
            partnerName: 'Mike Johnson',
            skillOffered: 'Web Development',
            skillReceived: 'Marketing Strategy',
            date: '2024-12-15',
            rating: 5,
            status: 'completed'
        },
        {
            partnerName: 'Emma Davis',
            skillOffered: 'Photography',
            skillReceived: 'Yoga Instruction',
            date: '2024-12-10',
            rating: 4,
            status: 'completed'
        },
        {
            partnerName: 'Alex Rivera',
            skillOffered: 'UI/UX Design',
            skillReceived: 'Content Writing',
            date: '2024-12-20',
            rating: 0,
            status: 'in-progress'
        }
    ]
};

// Initialize page when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    initializePage();
    setupEventListeners();
});

// Initialize page with profile data
function initializePage() {
    loadProfileData();
    setupTabSwitching();
    setupAnimations();
}

// Load profile data into the page
function loadProfileData() {
    // Update basic profile info
    document.getElementById('profileName').textContent = profileData.name;
    document.getElementById('profileLocation').textContent = profileData.location;
    document.getElementById('joinDate').textContent = profileData.joinDate;
    document.getElementById('totalSwaps').textContent = profileData.totalSwaps;
    document.getElementById('completedSwaps').textContent = profileData.completedSwaps;
    document.getElementById('profileBio').textContent = profileData.bio;
    
    // Update profile image
    const profileImg = document.getElementById('profileImage');
    profileImg.src = profileData.avatar;
    profileImg.alt = profileData.name;
    
    // Update rating display
    updateRatingDisplay(profileData.rating);
    
    // Load skills data
    loadSkillsData();
    
    // Load swap history
    loadSwapHistory();
}

// Update rating stars display
function updateRatingDisplay(rating) {
    const ratingContainer = document.getElementById('profileRating');
    const stars = ratingContainer.querySelectorAll('i');
    
    stars.forEach((star, index) => {
        if (index < Math.floor(rating)) {
            star.className = 'fas fa-star text-warning';
        } else if (index < rating) {
            star.className = 'fas fa-star-half-alt text-warning';
        } else {
            star.className = 'far fa-star text-muted';
        }
    });
}

// Load skills data
function loadSkillsData() {
    // Load top skills for overview
    const topSkillsContainer = document.getElementById('topSkills');
    topSkillsContainer.innerHTML = '';
    
    profileData.skillsOffered.forEach(skill => {
        const skillCard = createSkillCard(skill, 'overview');
        topSkillsContainer.appendChild(skillCard);
    });
    
    // Load offered skills
    const offeredSkillsContainer = document.getElementById('skillsOffered');
    offeredSkillsContainer.innerHTML = '';
    
    profileData.skillsOffered.forEach(skill => {
        const skillCard = createSkillCard(skill, 'offered');
        offeredSkillsContainer.appendChild(skillCard);
    });
    
    // Load wanted skills
    const wantedSkillsContainer = document.getElementById('skillsWanted');
    wantedSkillsContainer.innerHTML = '';
    
    profileData.skillsWanted.forEach(skill => {
        const skillCard = createSkillCard(skill, 'wanted');
        wantedSkillsContainer.appendChild(skillCard);
    });
}

// Create skill card element
function createSkillCard(skill, type) {
    const col = document.createElement('div');
    col.className = 'col-md-6 mb-3';
    
    let cardClass = 'skill-card p-3 rounded-3';
    if (type === 'offered') {
        cardClass += ' bg-success-subtle border border-success-subtle';
    } else if (type === 'wanted') {
        cardClass += ' bg-primary-subtle border border-primary-subtle';
    } else {
        cardClass += ' bg-gradient-primary';
    }
    
    const badgeClass = getBadgeClass(skill.level);
    
    col.innerHTML = `
        <div class="${cardClass}">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-semibold mb-0">${skill.name}</h6>
                <span class="badge ${badgeClass}">${skill.level}</span>
            </div>
            <small class="text-muted">${skill.category}</small>
        </div>
    `;
    
    return col;
}

// Get badge class based on skill level
function getBadgeClass(level) {
    switch (level) {
        case 'Expert': return 'bg-success';
        case 'Intermediate': return 'bg-info';
        case 'Beginner': return 'bg-warning';
        default: return 'bg-secondary';
    }
}

// Load swap history
function loadSwapHistory() {
    const historyContainer = document.getElementById('swapHistory');
    historyContainer.innerHTML = '';
    
    profileData.swapHistory.forEach(swap => {
        const historyItem = createSwapHistoryItem(swap);
        historyContainer.appendChild(historyItem);
    });
}

// Create swap history item
function createSwapHistoryItem(swap) {
    const item = document.createElement('div');
    item.className = 'swap-history-item bg-light p-3 rounded-3 mb-3';
    
    const statusBadge = getStatusBadge(swap.status);
    const ratingStars = swap.status === 'completed' ? createRatingStars(swap.rating) : '';
    const statusIcon = swap.status === 'completed' ? 
        '<i class="fas fa-check-circle text-success"></i>' : 
        '<i class="fas fa-clock text-warning"></i>';
    
    const formattedDate = new Date(swap.date).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
    
    item.innerHTML = `
        <div class="d-flex justify-content-between align-items-start">
            <div class="flex-grow-1">
                <div class="d-flex align-items-center mb-2">
                    <h6 class="fw-semibold mb-0 me-3">${swap.partnerName}</h6>
                    <span class="badge ${statusBadge}">${swap.status.replace('-', ' ').replace(/\b\w/g, l => l.toUpperCase())}</span>
                </div>
                <div class="text-muted mb-2">
                    <strong>Offered:</strong> ${swap.skillOffered} → 
                    <strong>Received:</strong> ${swap.skillReceived}
                </div>
                <small class="text-muted">${formattedDate}</small>
            </div>
            <div class="text-end">
                ${ratingStars}
                ${statusIcon}
            </div>
        </div>
    `;
    
    return item;
}

// Get status badge class
function getStatusBadge(status) {
    switch (status) {
        case 'completed': return 'bg-success';
        case 'in-progress': return 'bg-warning';
        case 'pending': return 'bg-secondary';
        default: return 'bg-secondary';
    }
}

// Create rating stars HTML
function createRatingStars(rating) {
    let starsHtml = '<div class="stars mb-1">';
    for (let i = 1; i <= 5; i++) {
        if (i <= rating) {
            starsHtml += '<i class="fas fa-star text-warning"></i>';
        } else {
            starsHtml += '<i class="far fa-star text-muted"></i>';
        }
    }
    starsHtml += '</div>';
    return starsHtml;
}

// Setup tab switching functionality
function setupTabSwitching() {
    const tabLinks = document.querySelectorAll('#profileTabs .nav-link');
    
    tabLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Remove active class from all tabs
            tabLinks.forEach(l => l.classList.remove('active'));
            
            // Add active class to clicked tab
            this.classList.add('active');
            
            // Show corresponding tab content
            const targetTab = this.getAttribute('href');
            showTabContent(targetTab);
        });
    });
}

// Show specific tab content
function showTabContent(targetTab) {
    const tabPanes = document.querySelectorAll('.tab-pane');
    
    tabPanes.forEach(pane => {
        pane.classList.remove('show', 'active');
    });
    
    const targetPane = document.querySelector(targetTab);
    if (targetPane) {
        targetPane.classList.add('show', 'active');
    }
}

// Setup event listeners
function setupEventListeners() {
    // Message modal event listeners
    const messageModal = new bootstrap.Modal(document.getElementById('messageModal'));
    
    // Setup form submission
    document.getElementById('messageForm').addEventListener('submit', function(e) {
        e.preventDefault();
        sendMessage();
    });
}

// Setup animations
function setupAnimations() {
    // Add intersection observer for scroll animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);
    
    // Observe skill cards and history items
    document.querySelectorAll('.skill-card, .swap-history-item').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(20px)';
        el.style.transition = 'all 0.6s ease';
        observer.observe(el);
    });
}

// Open message modal
function openMessageModal() {
    const messageModal = new bootstrap.Modal(document.getElementById('messageModal'));
    messageModal.show();
    
    // Focus on textarea when modal opens
    document.getElementById('messageModal').addEventListener('shown.bs.modal', function() {
        document.getElementById('messageText').focus();
    });
}

// Send message function
function sendMessage() {
    const messageText = document.getElementById('messageText').value.trim();
    
    if (!messageText) {
        alert('Please enter a message before sending.');
        return;
    }
    
    // Show loading state
    const sendButton = event.target;
    const originalText = sendButton.innerHTML;
    sendButton.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Sending...';
    sendButton.disabled = true;
    
    // Simulate API call
    setTimeout(() => {
        // Hide modal
        const messageModal = bootstrap.Modal.getInstance(document.getElementById('messageModal'));
        messageModal.hide();
        
        // Clear form
        document.getElementById('messageText').value = '';
        
        // Reset button
        sendButton.innerHTML = originalText;
        sendButton.disabled = false;
        
        // Show success message
        showNotification('Message sent successfully!', 'success');
    }, 1500);
}

// Go back function
function goBack() {
    // In a real application, this would navigate back to the search page
    if (window.history.length > 1) {
        window.history.back();
    } else {
        // Fallback to home page or search page
        window.location.href = 'index.php';
    }
}

// Show notification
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
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        if (notification.parentNode) {
            notification.remove();
        }
    }, 5000);
}

// Utility function to format dates
function formatDate(dateString) {
    const options = { year: 'numeric', month: 'long', day: 'numeric' };
    return new Date(dateString).toLocaleDateString('en-US', options);
}

// Utility function to capitalize first letter
function capitalizeFirst(str) {
    return str.charAt(0).toUpperCase() + str.slice(1);
}

// Handle responsive behavior
function handleResponsive() {
    const isMobile = window.innerWidth < 768;
    
    if (isMobile) {
        // Adjust sticky positioning for mobile
        const profileCard = document.querySelector('.profile-card');
        profileCard.classList.remove('sticky-top');
    } else {
        // Re-enable sticky positioning for desktop
        const profileCard = document.querySelector('.profile-card');
        profileCard.classList.add('sticky-top');
    }
}

// Listen for window resize
window.addEventListener('resize', handleResponsive);

// Initialize responsive behavior
handleResponsive();