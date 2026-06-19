/**
 * TurfEase - Main JavaScript
 */

document.addEventListener('DOMContentLoaded', function() {
    // Mobile Menu Toggle
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const navLinks = document.getElementById('navLinks');
    const navAuth = document.getElementById('navAuth');
    
    if (mobileMenuBtn) {
        mobileMenuBtn.addEventListener('click', function() {
            navLinks?.classList.toggle('active');
            navAuth?.classList.toggle('active');
            this.classList.toggle('active');
        });
    }
    
    // User Dropdown
    const userBtn = document.getElementById('userBtn');
    const userDropdown = document.getElementById('userDropdown');
    
    if (userBtn && userDropdown) {
        userBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            userDropdown.classList.toggle('active');
        });
        
        document.addEventListener('click', function() {
            userDropdown.classList.remove('active');
        });
    }
    
    // Flash Message Auto-dismiss
    const flashMessage = document.getElementById('flashMessage');
    if (flashMessage) {
        setTimeout(function() {
            flashMessage.style.opacity = '0';
            flashMessage.style.transform = 'translateX(-50%) translateY(-20px)';
            setTimeout(function() {
                flashMessage.remove();
            }, 300);
        }, 5000);
    }
    
    // Smooth Scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(function(anchor) {
        anchor.addEventListener('click', function(e) {
            const targetId = this.getAttribute('href');
            if (targetId === '#') return;
            
            const target = document.querySelector(targetId);
            if (target) {
                e.preventDefault();
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
                
                // Close mobile menu if open
                navLinks?.classList.remove('active');
                navAuth?.classList.remove('active');
                mobileMenuBtn?.classList.remove('active');
            }
        });
    });
    
    // Navbar background on scroll
    const navbar = document.querySelector('.navbar');
    if (navbar) {
        window.addEventListener('scroll', function() {
            if (window.scrollY > 50) {
                navbar.style.background = 'rgba(10, 10, 10, 0.98)';
            } else {
                navbar.style.background = 'rgba(10, 10, 10, 0.9)';
            }
        });
    }
    
    // Dashboard Tabs
    const dashboardTabs = document.querySelectorAll('.dashboard-tab');
    const dashboardPanels = document.querySelectorAll('.dashboard-panel');
    
    dashboardTabs.forEach(function(tab) {
        tab.addEventListener('click', function() {
            const target = this.dataset.tab;
            
            dashboardTabs.forEach(function(t) {
                t.classList.remove('active');
            });
            this.classList.add('active');
            
            dashboardPanels.forEach(function(panel) {
                panel.style.display = panel.id === target ? 'block' : 'none';
            });
        });
    });
    
    // Date picker minimum date (today)
    const dateInputs = document.querySelectorAll('input[type="date"]');
    const today = new Date().toISOString().split('T')[0];
    dateInputs.forEach(function(input) {
        input.setAttribute('min', today);
        if (!input.value) {
            input.value = today;
        }
    });

    // Check URL for tab parameter and switch tab
    const urlParams = new URLSearchParams(window.location.search);
    const tabParam = urlParams.get('tab');
    if (tabParam) {
        const tabToActivate = document.querySelector(`.dashboard-tab[data-tab="${tabParam}"]`);
        if (tabToActivate) {
            tabToActivate.click();
        }
    }
});

// Password Toggle Function
function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    const type = input.type === 'password' ? 'text' : 'password';
    input.type = type;
}

// Confirm Delete Function
function confirmDelete(message) {
    return confirm(message || 'Are you sure you want to delete this?');
}

// Format Currency
function formatCurrency(amount) {
    return '₹' + parseInt(amount).toLocaleString('en-IN');
}

// AJAX Helper
async function fetchAPI(url, options = {}) {
    try {
        const response = await fetch(url, {
            headers: {
                'Content-Type': 'application/json',
                ...options.headers
            },
            ...options
        });
        return await response.json();
    } catch (error) {
        console.error('API Error:', error);
        return { success: false, message: 'An error occurred. Please try again.' };
    }
}
