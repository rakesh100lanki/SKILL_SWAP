

document.addEventListener('DOMContentLoaded', function() {
    // Navigation functionality
    initializeNavigation();
    
    // Initialize various components
    initializeSearch();
    initializeModals();
    initializeTooltips();
    initializeTables();
    
    // Load initial data
    loadDashboardData();
    // const totalUsers = window.totalUsersFromPHP;
    
});

document.getElementById('userSearch').addEventListener('keyup', function() {
        const searchText = this.value.toLowerCase();
        const rows = document.querySelectorAll('#userTable tbody tr');

        rows.forEach(row => {
            const rowText = row.textContent.toLowerCase();
            if (rowText.includes(searchText)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });

// Navigation Management
function initializeNavigation() {
    const navLinks = document.querySelectorAll('.nav-link[data-section]');
    const contentSections = document.querySelectorAll('.content-section');
    const pageTitle = document.getElementById('page-title');
    
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            
            const targetSection = this.getAttribute('data-section');
            
            // Update active nav link
            navLinks.forEach(nav => nav.classList.remove('active'));
            this.classList.add('active');
            
            // Show target section, hide others
            contentSections.forEach(section => {
                if (section.id === `${targetSection}-section`) {
                    section.classList.remove('d-none');
                } else {
                    section.classList.add('d-none');
                }
            });
            
            // Update page title
            const sectionTitle = this.textContent.trim();
            pageTitle.textContent = sectionTitle;
            
            // Load section-specific data
            loadSectionData(targetSection);
        });
    });
}

// Search functionality
// function initializeSearch() {
//     const searchInputs = document.querySelectorAll('input[type="text"][placeholder*="Search"]');
    
//     searchInputs.forEach(input => {
//         input.addEventListener('input', function() {
//             const searchTerm = this.value.toLowerCase();
//             const table = this.closest('.card').querySelector('table tbody');
            
//             if (table) {
//                 const rows = table.querySelectorAll('tr');
//                 rows.forEach(row => {
//                     const text = row.textContent.toLowerCase();
//                     if (text.includes(searchTerm)) {
//                         row.style.display = '';
//                     } else {
//                         row.style.display = 'none';
//                     }
//                 });
//             }
//         });
//     });
// }

// Modal Management
function initializeModals() {
    // Add Skill Modal
    const addSkillBtn = document.querySelector('button[data-bs-target="#addSkillModal"]');
    if (addSkillBtn) {
        addSkillBtn.addEventListener('click', function() {
            console.log('Add Skill Modal opened');
        });
    }
    
    // Form submissions
    const forms = document.querySelectorAll('.modal form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            handleFormSubmission(this);
        });
    });
}

// Tooltips initialization
function initializeTooltips() {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
}

// Table functionality
function initializeTables() {
    // Add sorting functionality
    const tableHeaders = document.querySelectorAll('th');
    tableHeaders.forEach(header => {
        if (header.textContent.trim() && !header.querySelector('i')) {
            header.style.cursor = 'pointer';
            header.addEventListener('click', function() {
                sortTable(this);
            });
        }
    });
    
    // Add row selection
    const tableRows = document.querySelectorAll('tbody tr');
    tableRows.forEach(row => {
        row.addEventListener('click', function(e) {
            if (!e.target.closest('button')) {
                this.classList.toggle('table-active');
            }
        });
    });
}

// Load Dashboard Data
function loadDashboardData() {
    // Simulate API call to load dashboard statistics
    setTimeout(() => {
        updateDashboardStats({
            totalUsers: totalUsers,
            activeSwaps: 342,
            totalSkills: 1247,
            pendingReports: 18
        });
    }, 1000);
}

// Update Dashboard Statistics
function updateDashboardStats(stats) {
    // Update the stats cards with animation
    animateCounter('.card .h5', stats.totalUsers, 0);
    // Add more stat updates as needed
}

// Animate Counter
function animateCounter(selector, endValue, startValue = 0) {
    const element = document.querySelector(selector);
    if (!element) return;
    
    const duration = 1500;
    const startTime = performance.now();
    
    function updateCounter(currentTime) {
        const elapsed = currentTime - startTime;
        const progress = Math.min(elapsed / duration, 1);
        
        const currentValue = Math.floor(startValue + (endValue - startValue) * progress);
        element.textContent = currentValue.toLocaleString();
        
        if (progress < 1) {
            requestAnimationFrame(updateCounter);
        }
    }
    
    requestAnimationFrame(updateCounter);
}

// Load Section Data
function loadSectionData(section) {
    switch(section) {
        case 'skills':
            loadSkillsData();
            break;
        case 'swaps':
            loadSwapsData();
            break;
        case 'ratings':
            loadRatingsData();
            break;
        case 'reports':
            loadReportsData();
            break;
        case 'tokens':
            loadTokensData();
            break;
        case 'security':
            loadSecurityData();
            break;
        default:
            break;
    }
}

// Skills Management Functions
function loadSkillsData() {
    console.log('Loading skills data...');
    // Simulate API call
    // Update table with skills data
}

function addNewSkill(skillData) {
    console.log('Adding new skill:', skillData);
    // API call to add skill
    // Update UI
    showNotification('Skill added successfully!', 'success');
}

function editSkill(skillId) {
    console.log('Editing skill:', skillId);
    // Open edit modal with skill data
}

function deleteSkill(skillId) {
    if (confirm('Are you sure you want to delete this skill?')) {
        console.log('Deleting skill:', skillId);
        // API call to delete skill
        showNotification('Skill deleted successfully!', 'success');
    }
}

// Swaps Monitoring Functions
function loadSwapsData() {
    console.log('Loading swaps data...');
    // Update swap monitoring table
}

function viewSwapDetails(swapId) {
    console.log('Viewing swap details:', swapId);
    // Open swap details modal
}

// Reports Management Functions
function loadReportsData() {
    console.log('Loading reports data...');
    // Update reports table
}

function viewReport(reportId) {
    console.log('Viewing report:', reportId);
    // Open report details modal
}

function resolveReport(reportId) {
    console.log('Resolving report:', reportId);
    // API call to resolve report
    showNotification('Report resolved successfully!', 'success');
}

function dismissReport(reportId) {
    console.log('Dismissing report:', reportId);
    // API call to dismiss report
    showNotification('Report dismissed!', 'info');
}

// Token Management Functions
function loadTokensData() {
    console.log('Loading tokens data...');
    // Update token statistics and transactions
}

function adjustUserTokens(userId, amount, type, reason) {
    console.log('Adjusting tokens for user:', userId, amount, type, reason);
    // API call to adjust tokens
    showNotification('Tokens adjusted successfully!', 'success');
}

// Security Functions
function loadSecurityData() {
    console.log('Loading security data...');
    // Update IP management table
}

function blockIP(ipAddress, reason, duration) {
    console.log('Blocking IP:', ipAddress, reason, duration);
    // API call to block IP
    showNotification('IP address blocked successfully!', 'warning');
}

function unblockIP(ipAddress) {
    console.log('Unblocking IP:', ipAddress);
    // API call to unblock IP
    showNotification('IP address unblocked!', 'success');
}

// Utility Functions
function handleFormSubmission(form) {
    const formData = new FormData(form);
    const data = {};
    
    for (let [key, value] of formData.entries()) {
        data[key] = value;
    }
    
    console.log('Form submitted:', data);
    
    // Show loading state
    const submitBtn = form.querySelector('button[type="submit"], .btn-primary');
    if (submitBtn) {
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Processing...';
        submitBtn.disabled = true;
    }
    
    // Simulate API call
    setTimeout(() => {
        if (submitBtn) {
            submitBtn.innerHTML = submitBtn.textContent.replace('Processing...', 'Success!');
            setTimeout(() => {
                // Close modal
                const modal = bootstrap.Modal.getInstance(form.closest('.modal'));
                if (modal) {
                    modal.hide();
                }
                
                // Reset button
                submitBtn.innerHTML = submitBtn.dataset.originalText || 'Submit';
                submitBtn.disabled = false;
            }, 1000);
        }
    }, 2000);
}

function sortTable(header) {
    const table = header.closest('table');
    const tbody = table.querySelector('tbody');
    const rows = Array.from(tbody.querySelectorAll('tr'));
    const columnIndex = Array.from(header.parentNode.children).indexOf(header);
    
    const sortedRows = rows.sort((a, b) => {
        const aValue = a.children[columnIndex].textContent.trim();
        const bValue = b.children[columnIndex].textContent.trim();
        
        // Check if values are numbers
        if (!isNaN(aValue) && !isNaN(bValue)) {
            return parseFloat(aValue) - parseFloat(bValue);
        }
        
        return aValue.localeCompare(bValue);
    });
    
    // Toggle sort direction
    const isAscending = header.classList.contains('sort-asc');
    if (isAscending) {
        sortedRows.reverse();
        header.classList.remove('sort-asc');
        header.classList.add('sort-desc');
    } else {
        header.classList.remove('sort-desc');
        header.classList.add('sort-asc');
    }
    
    // Clear other headers
    header.parentNode.querySelectorAll('th').forEach(th => {
        if (th !== header) {
            th.classList.remove('sort-asc', 'sort-desc');
        }
    });
    
    // Reorder rows
    sortedRows.forEach(row => tbody.appendChild(row));
}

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

function exportData(section) {
    console.log('Exporting data for section:', section);
    // Implement export functionality
    showNotification('Data export initiated!', 'info');
}

// Rating and Feedback Functions
function loadRatingsData() {
    console.log('Loading ratings and feedback data...');
    // Update ratings display
}

// Event Listeners for Action Buttons
document.addEventListener('click', function(e) {
    const target = e.target.closest('button');
    if (!target) return;
    
    // Handle edit buttons
    if (target.querySelector('.fa-edit')) {
        const row = target.closest('tr');
        const id = row.querySelector('td:first-child').textContent;
        editSkill(id);
    }
    
    // Handle delete buttons
    if (target.querySelector('.fa-trash')) {
        const row = target.closest('tr');
        const id = row.querySelector('td:first-child').textContent;
        deleteSkill(id);
    }
    
    // Handle view buttons
    if (target.querySelector('.fa-eye')) {
        const row = target.closest('tr');
        const id = row.querySelector('td:first-child').textContent;
        viewSwapDetails(id);
    }
    
    // Handle block/unblock buttons
    if (target.querySelector('.fa-ban')) {
        const row = target.closest('tr');
        const ip = row.querySelector('td:first-child').textContent;
        blockIP(ip, 'Manual block', 'Permanent');
    }
    
    if (target.querySelector('.fa-unlock')) {
        const row = target.closest('tr');
        const ip = row.querySelector('td:first-child').textContent;
        unblockIP(ip);
    }
});

// Initialize progress bar animations
function animateProgressBars() {
    const progressBars = document.querySelectorAll('.progress-bar');
    progressBars.forEach(bar => {
        const width = bar.style.width;
        bar.style.width = '0%';
        setTimeout(() => {
            bar.style.width = width;
        }, 500);
    });
}

// Call animation on page load
setTimeout(animateProgressBars, 1000);