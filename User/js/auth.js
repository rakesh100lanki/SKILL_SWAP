// Authentication JavaScript functionality

class AuthManager {
    constructor() {
        this.init();
    }

    init() {
        this.setupPasswordToggle();
        this.setupPasswordStrength();
        this.setupFormValidation();
        this.setupSocialLogin();
    }

    // Password visibility toggle
    setupPasswordToggle() {
        const toggleButtons = document.querySelectorAll('#togglePassword');
        
        toggleButtons.forEach(button => {
            button.addEventListener('click', () => {
                const passwordInput = button.previousElementSibling;
                const icon = button.querySelector('i');
                
                if (passwordInput.type === 'password') {
                    passwordInput.type = 'text';
                    icon.classList.replace('fa-eye', 'fa-eye-slash');
                } else {
                    passwordInput.type = 'password';
                    icon.classList.replace('fa-eye-slash', 'fa-eye');
                }
            });
        });
    }

    // Password strength indicator
    setupPasswordStrength() {
        const passwordInput = document.getElementById('password');
        const strengthFill = document.getElementById('strengthFill');
        const strengthText = document.getElementById('strengthText');

        if (!passwordInput || !strengthFill || !strengthText) return;

        passwordInput.addEventListener('input', (e) => {
            const password = e.target.value;
            const strength = this.calculatePasswordStrength(password);
            
            this.updatePasswordStrength(strength, strengthFill, strengthText);
        });
    }

    calculatePasswordStrength(password) {
        let score = 0;
        const checks = {
            length: password.length >= 8,
            lowercase: /[a-z]/.test(password),
            uppercase: /[A-Z]/.test(password),
            numbers: /[0-9]/.test(password),
            special: /[^a-zA-Z0-9]/.test(password)
        };

        // Calculate score
        Object.values(checks).forEach(check => {
            if (check) score++;
        });

        // Determine strength level
        if (score < 2) return { level: 'weak', score };
        if (score < 3) return { level: 'fair', score };
        if (score < 4) return { level: 'good', score };
        return { level: 'strong', score };
    }

    updatePasswordStrength(strength, fillElement, textElement) {
        const levels = {
            weak: { text: 'Weak password', class: 'weak' },
            fair: { text: 'Fair password', class: 'fair' },
            good: { text: 'Good password', class: 'good' },
            strong: { text: 'Strong password', class: 'strong' }
        };

        const levelInfo = levels[strength.level];
        
        fillElement.className = `strength-fill ${levelInfo.class}`;
        textElement.textContent = levelInfo.text;
        textElement.className = `strength-text text-${levelInfo.class}`;
    }

    // Form validation
    setupFormValidation() {
        const loginForm = document.getElementById('loginForm');
        const signupForm = document.getElementById('signupForm');

        if (loginForm) {
            loginForm.addEventListener('submit', (e) => {
                e.preventDefault();
                this.handleLogin();
            });
        }

        if (signupForm) {
            signupForm.addEventListener('submit', (e) => {
                e.preventDefault();
                this.handleSignup();
            });

            // Password confirmation validation
            const confirmPassword = document.getElementById('confirmPassword');
            const password = document.getElementById('password');

            if (confirmPassword && password) {
                confirmPassword.addEventListener('input', () => {
                    this.validatePasswordMatch(password.value, confirmPassword.value, confirmPassword);
                });

                password.addEventListener('input', () => {
                    if (confirmPassword.value) {
                        this.validatePasswordMatch(password.value, confirmPassword.value, confirmPassword);
                    }
                });
            }
        }
    }

    validatePasswordMatch(password, confirmPassword, confirmInput) {
        if (password !== confirmPassword) {
            confirmInput.classList.add('is-invalid');
            this.showFieldError(confirmInput, 'Passwords do not match');
        } else {
            confirmInput.classList.remove('is-invalid');
            confirmInput.classList.add('is-valid');
            this.hideFieldError(confirmInput);
        }
    }

    showFieldError(field, message) {
        let errorDiv = field.nextElementSibling;
        if (!errorDiv || !errorDiv.classList.contains('invalid-feedback')) {
            errorDiv = document.createElement('div');
            errorDiv.className = 'invalid-feedback';
            field.parentNode.appendChild(errorDiv);
        }
        errorDiv.textContent = message;
    }

    hideFieldError(field) {
        const errorDiv = field.nextElementSibling;
        if (errorDiv && errorDiv.classList.contains('invalid-feedback')) {
            errorDiv.remove();
        }
    }

    // Login handler
    async handleLogin() {
        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;
        const rememberMe = document.getElementById('rememberMe').checked;

        // Show loading state
        const submitBtn = document.querySelector('#loginForm button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Signing In...';
        submitBtn.disabled = true;

        try {
            // Simulate API call
            await this.simulateApiCall();

            // Store user data (in real app, this would come from API)
            const userData = {
                email: email,
                name: 'Sarah Johnson',
                token: 'fake-jwt-token'
            };

            if (rememberMe) {
                localStorage.setItem('userToken', userData.token);
                localStorage.setItem('userData', JSON.stringify(userData));
            } else {
                sessionStorage.setItem('userToken', userData.token);
                sessionStorage.setItem('userData', JSON.stringify(userData));
            }

            // Show success message
            this.showSuccessMessage('Login successful! Redirecting...');

            // Redirect to dashboard
            setTimeout(() => {
                window.location.href = 'dashboard.html';
            }, 1500);

        } catch (error) {
            this.showErrorMessage('Invalid email or password. Please try again.');
        } finally {
            // Reset button state
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }
    }

    // Signup handler
    async handleSignup() {
        const formData = {
            firstName: document.getElementById('firstName').value,
            lastName: document.getElementById('lastName').value,
            email: document.getElementById('email').value,
            password: document.getElementById('password').value,
            confirmPassword: document.getElementById('confirmPassword').value,
            userType: document.getElementById('userType').value,
            agreeTerms: document.getElementById('agreeTerms').checked
        };

        // Validate form
        if (!this.validateSignupForm(formData)) return;

        // Show loading state
        const submitBtn = document.querySelector('#signupForm button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Creating Account...';
        submitBtn.disabled = true;

        try {
            // Simulate API call
            await this.simulateApiCall();

            // Show success message
            this.showSuccessMessage('Account created successfully! Please check your email to verify your account.');

            // Reset form
            document.getElementById('signupForm').reset();

            // Redirect to login after delay
            setTimeout(() => {
                window.location.href = 'login.html';
            }, 3000);

        } catch (error) {
            this.showErrorMessage('An error occurred while creating your account. Please try again.');
        } finally {
            // Reset button state
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }
    }

    validateSignupForm(data) {
        let isValid = true;

        // Check if passwords match
        if (data.password !== data.confirmPassword) {
            this.showErrorMessage('Passwords do not match');
            isValid = false;
        }

        // Check password strength
        const strength = this.calculatePasswordStrength(data.password);
        if (strength.score < 3) {
            this.showErrorMessage('Please choose a stronger password');
            isValid = false;
        }

        // Check if terms are agreed
        if (!data.agreeTerms) {
            this.showErrorMessage('You must agree to the Terms of Service and Privacy Policy');
            isValid = false;
        }

        // Check required fields
        const requiredFields = ['firstName', 'lastName', 'email', 'password', 'userType'];
        requiredFields.forEach(field => {
            if (!data[field]) {
                this.showErrorMessage('Please fill in all required fields');
                isValid = false;
            }
        });

        return isValid;
    }

    // Social login setup
    setupSocialLogin() {
        const socialButtons = document.querySelectorAll('.social-btn');
        
        socialButtons.forEach(button => {
            button.addEventListener('click', (e) => {
                e.preventDefault();
                const provider = button.textContent.includes('Google') ? 'google' : 'facebook';
                this.handleSocialLogin(provider);
            });
        });
    }

    handleSocialLogin(provider) {
        // Show loading state
        const button = event.target.closest('.social-btn');
        const originalText = button.innerHTML;
        button.innerHTML = `<i class="fas fa-spinner fa-spin me-2"></i>Connecting...`;
        button.disabled = true;

        // Simulate social login
        setTimeout(() => {
            this.showInfoMessage(`${provider.charAt(0).toUpperCase() + provider.slice(1)} login would be implemented here`);
            
            // Reset button
            button.innerHTML = originalText;
            button.disabled = false;
        }, 2000);
    }

    // Utility methods
    async simulateApiCall() {
        return new Promise((resolve, reject) => {
            setTimeout(() => {
                // Simulate 90% success rate
                if (Math.random() > 0.1) {
                    resolve();
                } else {
                    reject(new Error('API Error'));
                }
            }, 2000);
        });
    }

    showSuccessMessage(message) {
        this.showMessage(message, 'success');
    }

    showErrorMessage(message) {
        this.showMessage(message, 'error');
    }

    showInfoMessage(message) {
        this.showMessage(message, 'info');
    }

    showMessage(message, type) {
        // Remove existing messages
        const existingMessages = document.querySelectorAll('.auth-message');
        existingMessages.forEach(msg => msg.remove());

        // Create message element
        const messageDiv = document.createElement('div');
        messageDiv.className = `auth-message alert alert-${type === 'error' ? 'danger' : type} alert-dismissible fade show`;
        messageDiv.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;

        // Insert message at top of form
        const form = document.querySelector('.auth-form');
        if (form) {
            form.insertBefore(messageDiv, form.firstChild);
        }

        // Auto-remove after 5 seconds
        setTimeout(() => {
            if (messageDiv.parentElement) {
                messageDiv.remove();
            }
        }, 5000);
    }
}

// Initialize auth manager when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    window.authManager = new AuthManager();
});

// Export for use in other files
if (typeof module !== 'undefined' && module.exports) {
    module.exports = AuthManager;
}