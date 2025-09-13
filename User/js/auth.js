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
   } 
