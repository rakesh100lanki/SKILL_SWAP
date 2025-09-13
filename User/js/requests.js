// Requests page functionality

document.addEventListener('DOMContentLoaded', function() {
    initializeRequestsPage();
});

function initializeRequestsPage() {
    loadRequestTabs();
    setupTabSwitching();
    loadAllRequests();
}

function setupTabSwitching() {
    const tabs = document.querySelectorAll('#requestTabs button[data-bs-toggle="tab"]');
    tabs.forEach(tab => {
        tab.addEventListener('shown.bs.tab', function(event) {
            const targetTab = event.target.getAttribute('data-bs-target');
            loadRequestsForTab(targetTab);
        });
    });
}

function loadAllRequests() {
    loadRequestsForTab('#received');
    setTimeout(() => loadRequestsForTab('#sent'), 200);
    setTimeout(() => loadRequestsForTab('#active'), 400);
    setTimeout(() => loadRequestsForTab('#completed'), 600);
}

function loadRequestTabs() {
    // Update tab badges with current counts
    const counts = {
        received: 4,
        sent: 7,
        active: 3,
        completed: 12
    };
    
    Object.keys(counts).forEach(type => {
        const badge = document.querySelector(`#${type}-tab .badge`);
        if (badge) {
            badge.textContent = counts[type];
        }
    });
}

function loadRequestsForTab(tabId) {
    const container = document.querySelector(tabId);
    if (!container) return;
    
    const tabType = tabId.replace('#', '');
    let requests = [];
    
    switch(tabType) {
        case 'received':
            requests = getReceivedRequests();
            break;
        case 'sent':
            requests = getSentRequests();
            break;
        case 'active':
            requests = getActiveRequests();
            break;
        case 'completed':
            requests = getCompletedRequests();
            break;
    }
    
    renderRequests(container, requests, tabType);
}

function getReceivedRequests() {
    return [
        {
            id: 1,
            user: {
                name: 'Sarah Johnson',
                avatar: 'https://images.pexels.com/photos/1043474/pexels-photo-1043474.jpeg?auto=compress&cs=tinysrgb&w=60&h=60&fit=crop',
                rating: 4.8
            },
            skillWanted: 'React',
            skillOffered: 'UI/UX Design',
            message: 'Hi John! I\'ve been following your React tutorials and would love to learn from you. In exchange, I can help you with UI/UX design principles and user research techniques.',
            date: '2024-01-15T10:30:00',
            status: 'pending',
            preferredTime: 'Weekends'
        },
        {
            id: 2,
            user: {
                name: 'Alex Martinez',
                avatar: 'https://images.pexels.com/photos/1222271/pexels-photo-1222271.jpeg?auto=compress&cs=tinysrgb&w=60&h=60&fit=crop',
                rating: 4.6
            },
            skillWanted: 'Node.js',
            skillOffered: 'Spanish Language',
            message: 'Hello! I\'m a native Spanish speaker and language teacher. I\'d like to learn Node.js backend development from you. I can teach you conversational Spanish in return.',
            date: '2024-01-14T16:20:00',
            status: 'pending',
            preferredTime: 'Weekday evenings'
        },
        {
            id: 3,
            user: {
                name: 'Emma Wilson',
                avatar: 'https://images.pexels.com/photos/1231230/pexels-photo-1231230.jpeg?auto=compress&cs=tinysrgb&w=60&h=60&fit=crop',
                rating: 4.9
            },
            skillWanted: 'JavaScript',
            skillOffered: 'Digital Marketing',
            message: 'I\'m a digital marketing specialist looking to transition into web development. I\'d love to learn JavaScript fundamentals from you, and I can teach you SEO, social media marketing, and content strategy.',
            date: '2024-01-14T12:15:00',
            status: 'pending',
            preferredTime: 'Flexible'
        },
        {
            id: 4,
            user: {
                name: 'David Kim',
                avatar: 'https://images.pexels.com/photos/1300402/pexels-photo-1300402.jpeg?auto=compress&cs=tinysrgb&w=60&h=60&fit=crop',
                rating: 4.7
            },
            skillWanted: 'React',
            skillOffered: 'Photography',
            message: 'I\'m a professional photographer interested in building a portfolio website with React. I can teach you portrait photography, photo editing, and composition in exchange for React lessons.',
            date: '2024-01-13T14:45:00',
            status: 'pending',
            preferredTime: 'Weekends'
        }
    ];
}

function getSentRequests() {
    return [
        {
            id: 5,
            user: {
                name: 'Lisa Chen',
                avatar: 'https://images.pexels.com/photos/1239288/pexels-photo-1239288.jpeg?auto=compress&cs=tinysrgb&w=60&h=60&fit=crop',
                rating: 4.9
            },
            skillWanted: 'Python',
            skillOffered: 'JavaScript',
            message: 'Hi Lisa! I saw your Python data science tutorials and would love to learn from you. I can teach you JavaScript and React in return.',
            date: '2024-01-15T09:00:00',
            status: 'pending',
            preferredTime: 'Weekends'
        },
        {
            id: 6,
            user: {
                name: 'Mark Thompson',
                avatar: 'https://images.pexels.com/photos/1212984/pexels-photo-1212984.jpeg?auto=compress&cs=tinysrgb&w=60&h=60&fit=crop',
                rating: 4.5
            },
            skillWanted: 'Graphic Design',
            skillOffered: 'React',
            message: 'Hi Mark! I\'d love to learn graphic design and Adobe Creative Suite from you. I can help you with React development in exchange.',
            date: '2024-01-12T15:30:00',
            status: 'accepted',
            preferredTime: 'Weekday evenings'
        }
    ];
}

function getActiveRequests() {
    return [
        {
            id: 7,
            user: {
                name: 'Rachel Green',
                avatar: 'https://images.pexels.com/photos/1036623/pexels-photo-1036623.jpeg?auto=compress&cs=tinysrgb&w=60&h=60&fit=crop',
                rating: 4.8
            },
            skillWanted: 'React',
            skillOffered: 'Content Writing',
            message: 'Learning React fundamentals and hooks.',
            date: '2024-01-10T10:00:00',
            status: 'active',
            nextSession: '2024-01-16T14:00:00',
            progress: 60
        },
        {
            id: 8,
            user: {
                name: 'Tom Wilson',
                avatar: 'https://images.pexels.com/photos/1222271/pexels-photo-1222271.jpeg?auto=compress&cs=tinysrgb&w=60&h=60&fit=crop',
                rating: 4.6
            },
            skillWanted: 'Node.js',
            skillOffered: 'DevOps',
            message: 'Working on backend API development.',
            date: '2024-01-08T16:30:00',
            status: 'active',
            nextSession: '2024-01-17T10:00:00',
            progress: 40
        }
    ];
}

function getCompletedRequests() {
    return [
        {
            id: 9,
            user: {
                name: 'Jennifer Davis',
                avatar: 'https://images.pexels.com/photos/1043474/pexels-photo-1043474.jpeg?auto=compress&cs=tinysrgb&w=60&h=60&fit=crop',
                rating: 4.9
            },
            skillWanted: 'JavaScript',
            skillOffered: 'Project Management',
            message: 'Successfully completed JavaScript basics course.',
            date: '2024-01-05T14:00:00',
            completedDate: '2024-01-12T16:00:00',
            status: 'completed',
            rating: 5,
            review: 'Excellent teacher! Very patient and knowledgeable.'
        }
    ];
}

function renderRequests(container, requests, type) {
    SkillSwap.showLoading(container);
    
    setTimeout(() => {
        let requestsHTML = '';
        
        if (requests.length === 0) {
            requestsHTML = `
                <div class="text-center p-5">
                    <i class="bi bi-inbox display-1 text-muted"></i>
                    <h4 class="text-muted mt-3">No ${type} requests</h4>
                    <p class="text-muted">You don't have any ${type} requests at the moment.</p>
                    ${type === 'received' || type === 'sent' ? 
                        '<a href="search.html" class="btn btn-primary">Find Skills to Swap</a>' : 
                        ''
                    }
                </div>
            `;
        } else {
            requests.forEach(request => {
                requestsHTML += renderRequestItem(request, type);
            });
        }
        
        SkillSwap.hideLoading(container, requestsHTML);
    }, 500);
}

function renderRequestItem(request, type) {
    const statusBadgeClass = getStatusBadgeClass(request.status);
    const actionButtons = getActionButtons(request, type);
    
    let additionalInfo = '';
    if (request.status === 'active' && request.nextSession) {
        additionalInfo = `
            <div class="mt-3">
                <small class="text-muted">
                    <i class="bi bi-calendar me-1"></i>
                    Next session: ${SkillSwap.formatDate(request.nextSession)}
                </small>
                <div class="progress mt-2" style="height: 6px;">
                    <div class="progress-bar" role="progressbar" style="width: ${request.progress}%" 
                         aria-valuenow="${request.progress}" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
                <small class="text-muted">${request.progress}% completed</small>
            </div>
        `;
    } else if (request.status === 'completed' && request.review) {
        additionalInfo = `
            <div class="mt-3 p-3 bg-light rounded">
                <div class="rating-small mb-2">
                    ${generateStarRating(request.rating)}
                </div>
                <small class="text-muted">"${request.review}"</small>
            </div>
        `;
    }
    
    return `
        <div class="request-item fade-in" data-request-id="${request.id}">
            <div class="request-header">
                <div class="request-user">
                    <img src="${request.user.avatar}" alt="${request.user.name}">
                    <div>
                        <h6 class="mb-1">${request.user.name}</h6>
                        <div class="rating-small">
                            ${generateStarRating(request.user.rating)}
                            <small class="text-muted ms-1">${request.user.rating}</small>
                        </div>
                    </div>
                </div>
                <div class="request-status">
                    <span class="status-badge ${statusBadgeClass}">${request.status}</span>
                </div>
            </div>
            
            <div class="skill-exchange mb-3">
                <div class="row">
                    <div class="col-md-6">
                        <small class="text-muted">
                            ${type === 'sent' ? 'You want to learn:' : 'They want to learn:'}
                        </small>
                        <div class="skill-badge skill-intermediate d-inline-block">
                            <i class="bi bi-lightbulb me-1"></i>${request.skillWanted}
                        </div>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted">
                            ${type === 'sent' ? 'You can offer:' : 'They can offer:'}
                        </small>
                        <div class="skill-badge skill-advanced d-inline-block">
                            <i class="bi bi-gift me-1"></i>${request.skillOffered}
                        </div>
                    </div>
                </div>
            </div>
            
            <p class="text-muted">${request.message}</p>
            
            <div class="request-meta">
                <small class="text-muted">
                    <i class="bi bi-calendar me-1"></i>
                    ${SkillSwap.formatRelativeTime(request.date)}
                    ${request.preferredTime ? ` • Preferred: ${request.preferredTime}` : ''}
                </small>
            </div>
            
            ${additionalInfo}
            
            <div class="request-actions mt-3">
                ${actionButtons}
            </div>
        </div>
    `;
}

function getStatusBadgeClass(status) {
    const classes = {
        'pending': 'status-pending',
        'accepted': 'status-accepted',
        'active': 'status-accepted',
        'completed': 'status-completed',
        'declined': 'status-declined'
    };
    return classes[status] || 'status-pending';
}

function getActionButtons(request, type) {
    if (request.status === 'pending') {
        if (type === 'received') {
            return `
                <button class="btn btn-success btn-sm me-2" onclick="acceptRequest(${request.id})">
                    <i class="bi bi-check-circle me-1"></i>Accept
                </button>
                <button class="btn btn-outline-danger btn-sm me-2" onclick="declineRequest(${request.id})">
                    <i class="bi bi-x-circle me-1"></i>Decline
                </button>
                <button class="btn btn-outline-primary btn-sm" onclick="viewRequestDetails(${request.id})">
                    <i class="bi bi-eye me-1"></i>View Details
                </button>
            `;
        } else {
            return `
                <button class="btn btn-outline-secondary btn-sm me-2" onclick="cancelRequest(${request.id})">
                    <i class="bi bi-x-circle me-1"></i>Cancel
                </button>
                <button class="btn btn-outline-primary btn-sm" onclick="viewRequestDetails(${request.id})">
                    <i class="bi bi-eye me-1"></i>View Details
                </button>
            `;
        }
    } else if (request.status === 'active') {
        return `
            <button class="btn btn-primary btn-sm me-2" onclick="scheduleSession(${request.id})">
                <i class="bi bi-calendar-plus me-1"></i>Schedule Session
            </button>
            <button class="btn btn-outline-success btn-sm me-2" onclick="markCompleted(${request.id})">
                <i class="bi bi-check-circle me-1"></i>Mark Complete
            </button>
            <button class="btn btn-outline-primary btn-sm" onclick="openChat(${request.id})">
                <i class="bi bi-chat-dots me-1"></i>Message
            </button>
        `;
    } else if (request.status === 'completed') {
        return `
            <button class="btn btn-outline-primary btn-sm me-2" onclick="viewRequestDetails(${request.id})">
                <i class="bi bi-eye me-1"></i>View Details
            </button>
            <button class="btn btn-outline-warning btn-sm" onclick="requestAgain(${request.id})">
                <i class="bi bi-arrow-repeat me-1"></i>Request Again
            </button>
        `;
    } else {
        return `
            <button class="btn btn-outline-primary btn-sm" onclick="viewRequestDetails(${request.id})">
                <i class="bi bi-eye me-1"></i>View Details
            </button>
        `;
    }
}

function generateStarRating(rating) {
    const fullStars = Math.floor(rating);
    const hasHalfStar = rating % 1 !== 0;
    let starsHTML = '';
    
    for (let i = 0; i < fullStars; i++) {
        starsHTML += '<i class="bi bi-star-fill text-warning"></i>';
    }
    
    if (hasHalfStar) {
        starsHTML += '<i class="bi bi-star-half text-warning"></i>';
    }
    
    const emptyStars = 5 - Math.ceil(rating);
    for (let i = 0; i < emptyStars; i++) {
        starsHTML += '<i class="bi bi-star text-warning"></i>';
    }
    
    return starsHTML;
}

// Action handlers
function acceptRequest(requestId) {
    SkillSwap.showToast('Request accepted! You can now start your skill swap.', 'success');
    // Update the request status and re-render
    setTimeout(() => {
        loadRequestsForTab('#received');
        loadRequestsForTab('#active');
    }, 1000);
}

function declineRequest(requestId) {
    if (confirm('Are you sure you want to decline this request?')) {
        SkillSwap.showToast('Request declined.', 'info');
        setTimeout(() => {
            loadRequestsForTab('#received');
        }, 1000);
    }
}

function cancelRequest(requestId) {
    if (confirm('Are you sure you want to cancel this request?')) {
        SkillSwap.showToast('Request cancelled.', 'info');
        setTimeout(() => {
            loadRequestsForTab('#sent');
        }, 1000);
    }
}

function viewRequestDetails(requestId) {
    // This would typically fetch full request details
    SkillSwap.showModal('requestDetailsModal');
    // Load request details into modal
}

function scheduleSession(requestId) {
    SkillSwap.showToast('Opening session scheduler...', 'info');
    // This would open a scheduling interface
}

function markCompleted(requestId) {
    if (confirm('Are you sure this skill swap is completed?')) {
        SkillSwap.showToast('Skill swap marked as completed! Please leave a review.', 'success');
        setTimeout(() => {
            loadRequestsForTab('#active');
            loadRequestsForTab('#completed');
        }, 1000);
    }
}

function openChat(requestId) {
    window.location.href = `messages.html?chat=${requestId}`;
}

function requestAgain(requestId) {
    SkillSwap.showToast('Sending new swap request...', 'info');
    setTimeout(() => {
        loadRequestsForTab('#sent');
    }, 1000);
}

function sendRequest() {
    const form = document.getElementById('newRequestForm');
    if (!form.checkValidity()) {
        form.reportValidity();
        return;
    }
    
    const formData = new FormData(form);
    const requestData = {
        to: formData.get('requestTo'),
        skillWanted: formData.get('skillWanted'),
        skillOffered: formData.get('skillOffered'),
        message: formData.get('requestMessage'),
        preferredTime: formData.get('preferredTime')
    };
    
    SkillSwap.showToast('Skill swap request sent successfully!', 'success');
    SkillSwap.hideModal('newRequestModal');
    
    // Clear form
    form.reset();
    
    // Reload sent requests
    setTimeout(() => {
        loadRequestsForTab('#sent');
    }, 1000);
}

// Export functions for global access
window.RequestUtils = {
    acceptRequest,
    declineRequest,
    cancelRequest,
    viewRequestDetails,
    scheduleSession,
    markCompleted,
    openChat,
    requestAgain,
    sendRequest
};