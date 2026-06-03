// Authentication functionality

document.addEventListener('DOMContentLoaded', function() {
    // Initialize auth modal
    const authModal = new bootstrap.Modal(document.getElementById('authModal'));
    const authTabs = document.getElementById('authTabs');
    
    // Elements that trigger auth modal
    const authTriggers = [
        document.getElementById('loginBtn'),
        document.getElementById('signupBtn'),
        document.getElementById('heroSignupBtn'),
        document.getElementById('ctaSignupBtn'),
        document.querySelector('.login-link'),
        document.querySelector('.signup-link')
    ];
    
    // Show modal with login tab
    function showLoginModal() {
        const loginTab = new bootstrap.Tab(authTabs.querySelector('#login-tab'));
        loginTab.show();
        authModal.show();
    }
    
    // Show modal with signup tab
    function showSignupModal() {
        const signupTab = new bootstrap.Tab(authTabs.querySelector('#signup-tab'));
        signupTab.show();
        authModal.show();
    }
    
    // Add event listeners to all triggers
    authTriggers.forEach(trigger => {
        if (trigger) {
            trigger.addEventListener('click', function(e) {
                e.preventDefault();
                
                if (this.id === 'loginBtn' || this.classList.contains('login-link')) {
                    showLoginModal();
                } else {
                    showSignupModal();
                }
            });
        }
    });
    
    // Form submissions
    const loginForm = document.getElementById('loginForm');
    const signupForm = document.getElementById('signupForm');
    
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Get form values
            const email = document.getElementById('loginEmail').value;
            const password = document.getElementById('loginPassword').value;
            const rememberMe = document.getElementById('rememberMe').checked;
            
            // Here you would typically handle the login logic
            console.log('Login attempt with:', { email, password, rememberMe });
            
            // Simulate successful login
            setTimeout(() => {
                authModal.hide();
                
                // Redirect based on user type (in real app, this would come from server)
                const userType = Math.random() > 0.5 ? 'business' : 'customer';
                alert(`Successfully logged in as ${userType}! Redirecting to dashboard...`);
                
                // In real app: window.location.href = `/dashboard/${userType}`;
            }, 1000);
        });
    }
    
    if (signupForm) {
        signupForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Get form values
            const userType = document.querySelector('input[name="userType"]:checked').value;
            const name = document.getElementById('signupName').value;
            const email = document.getElementById('signupEmail').value;
            const password = document.getElementById('signupPassword').value;
            
            // Here you would typically handle the signup logic
            console.log('Signup attempt as:', { userType, name, email, password });
            
            // Simulate successful signup
            setTimeout(() => {
                authModal.hide();
                
                if (userType === 'business') {
                    // For business registration, show approval message
                    alert('Your business registration has been submitted for admin approval. You will be notified once approved.');
                } else {
                    // For customer registration, proceed directly
                    alert('Account created successfully! Redirecting to dashboard...');
                    // In real app: window.location.href = '/dashboard/customer';
                }
            }, 1000);
        });
    }
    
    // User type selection styling
    const userTypeRadios = document.querySelectorAll('input[name="userType"]');
    userTypeRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            // You can add visual feedback here if needed
            console.log('Selected user type:', this.value);
        });
    });
});