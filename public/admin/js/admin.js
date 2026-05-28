/**
 * Enhanced Admin Panel JavaScript
 * Provides improved interactions and animations
 */

class AdminPanel {
    constructor() {
        this.init();
    }

    init() {
        this.initMobileMenu();
        this.initDropdowns();
        this.initTooltips();
        this.initAnimations();
        this.initFormEnhancements();
        this.initTableEnhancements();
        this.initLoadingStates();
        this.initKeyboardShortcuts();
    }

    // Mobile Menu Management
    initMobileMenu() {
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('mobile-menu-overlay');

        if (mobileMenuBtn && sidebar && overlay) {
            mobileMenuBtn.addEventListener('click', () => this.toggleMobileMenu());
            overlay.addEventListener('click', () => this.closeMobileMenu());

            // Close on escape key
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && !sidebar.classList.contains('translate-x-full')) {
                    this.closeMobileMenu();
                }
            });
        }

        // Auto-close on window resize
        window.addEventListener('resize', () => {
            if (window.innerWidth >= 1024) {
                this.closeMobileMenu();
            }
        });
    }

    toggleMobileMenu() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('mobile-menu-overlay');

        sidebar.classList.toggle('translate-x-full');
        overlay.classList.toggle('hidden');
        document.body.classList.toggle('overflow-hidden');
    }

    closeMobileMenu() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('mobile-menu-overlay');

        sidebar.classList.add('translate-x-full');
        overlay.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    // Enhanced Dropdown Management
    initDropdowns() {
        // Close dropdowns when clicking outside
        document.addEventListener('click', (event) => {
            const dropdowns = document.querySelectorAll('[id$="-dropdown"]');
            dropdowns.forEach(dropdown => {
                const container = dropdown.closest('.dropdown-container');
                if (container && !container.contains(event.target)) {
                    this.closeDropdown(dropdown);
                }
            });
        });

        // Keyboard navigation for dropdowns
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                const openDropdowns = document.querySelectorAll('[id$="-dropdown"]:not(.hidden)');
                openDropdowns.forEach(dropdown => this.closeDropdown(dropdown));
            }
        });
    }

    toggleDropdown(id) {
        const dropdown = document.getElementById(id);
        const icon = document.getElementById(id + '-icon');

        if (dropdown) {
            const isHidden = dropdown.classList.contains('hidden');

            // Close all other dropdowns first
            const allDropdowns = document.querySelectorAll('[id$="-dropdown"]');
            allDropdowns.forEach(d => {
                if (d.id !== id) this.closeDropdown(d);
            });

            if (isHidden) {
                this.openDropdown(dropdown, icon);
            } else {
                this.closeDropdown(dropdown, icon);
            }
        }
    }

    openDropdown(dropdown, icon) {
        dropdown.classList.remove('hidden');
        if (icon) icon.classList.add('rotate-180');

        // Add animation class
        dropdown.style.opacity = '0';
        dropdown.style.transform = 'translateY(-10px)';

        requestAnimationFrame(() => {
            dropdown.style.transition = 'all 0.2s ease-out';
            dropdown.style.opacity = '1';
            dropdown.style.transform = 'translateY(0)';
        });
    }

    closeDropdown(dropdown, icon) {
        if (dropdown) {
            dropdown.classList.add('hidden');
            if (icon) icon.classList.remove('rotate-180');
        }
    }

    // Tooltip System
    initTooltips() {
        const tooltipElements = document.querySelectorAll('[title]');
        tooltipElements.forEach(element => {
            const title = element.getAttribute('title');
            element.removeAttribute('title');
            element.setAttribute('data-tooltip', title);

            element.addEventListener('mouseenter', (e) => this.showTooltip(e, title));
            element.addEventListener('mouseleave', () => this.hideTooltip());
        });
    }

    showTooltip(event, text) {
        const tooltip = document.createElement('div');
        tooltip.className = 'fixed bg-gray-900 text-white text-xs px-2 py-1 rounded shadow-lg z-50 pointer-events-none';
        tooltip.textContent = text;
        tooltip.id = 'admin-tooltip';

        document.body.appendChild(tooltip);

        const rect = event.target.getBoundingClientRect();
        tooltip.style.left = rect.left + (rect.width / 2) - (tooltip.offsetWidth / 2) + 'px';
        tooltip.style.top = rect.top - tooltip.offsetHeight - 5 + 'px';

        // Animation
        tooltip.style.opacity = '0';
        tooltip.style.transform = 'translateY(5px)';

        requestAnimationFrame(() => {
            tooltip.style.transition = 'all 0.2s ease-out';
            tooltip.style.opacity = '1';
            tooltip.style.transform = 'translateY(0)';
        });
    }

    hideTooltip() {
        const tooltip = document.getElementById('admin-tooltip');
        if (tooltip) {
            tooltip.style.opacity = '0';
            setTimeout(() => tooltip.remove(), 200);
        }
    }

    // Animation Enhancements
    initAnimations() {
        // Intersection Observer for fade-in animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-fade-in');
                }
            });
        }, observerOptions);

        // Observe cards and sections
        const animatedElements = document.querySelectorAll('.card, .stat-card, .sidebar-item');
        animatedElements.forEach(el => observer.observe(el));
    }

    // Form Enhancements
    initFormEnhancements() {
        // Auto-resize textareas
        const textareas = document.querySelectorAll('textarea');
        textareas.forEach(textarea => {
            textarea.addEventListener('input', () => {
                textarea.style.height = 'auto';
                textarea.style.height = textarea.scrollHeight + 'px';
            });
        });

        // Enhanced file inputs
        const fileInputs = document.querySelectorAll('input[type="file"]');
        fileInputs.forEach(input => {
            input.addEventListener('change', (e) => {
                const fileName = e.target.files[0]?.name;
                const label = input.nextElementSibling;
                if (label && fileName) {
                    label.textContent = fileName;
                    label.classList.add('text-primary-600');
                }
            });
        });

        // Form validation feedback
        const forms = document.querySelectorAll('form');
        forms.forEach(form => {
            form.addEventListener('submit', (e) => {
                const submitBtn = form.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.classList.add('loading');
                    submitBtn.disabled = true;

                    const originalText = submitBtn.textContent;
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin ml-2"></i> جاري المعالجة...';

                    // Reset after 5 seconds if form doesn't redirect
                    setTimeout(() => {
                        submitBtn.classList.remove('loading');
                        submitBtn.disabled = false;
                        submitBtn.textContent = originalText;
                    }, 5000);
                }
            });
        });
    }

    // Table Enhancements
    initTableEnhancements() {
        const tables = document.querySelectorAll('table');
        tables.forEach(table => {
            // Add hover effects to rows
            const rows = table.querySelectorAll('tbody tr');
            rows.forEach(row => {
                row.addEventListener('mouseenter', () => {
                    row.style.transform = 'scale(1.01)';
                });

                row.addEventListener('mouseleave', () => {
                    row.style.transform = 'scale(1)';
                });
            });

            // Make tables responsive
            if (!table.closest('.table-responsive')) {
                const wrapper = document.createElement('div');
                wrapper.className = 'table-responsive overflow-x-auto';
                table.parentNode.insertBefore(wrapper, table);
                wrapper.appendChild(table);
            }
        });
    }

    // Loading States
    initLoadingStates() {
        // Add loading states to buttons
        const buttons = document.querySelectorAll('button, a.btn-primary, a.btn-success, a.btn-warning, a.btn-danger');
        buttons.forEach(button => {
            button.addEventListener('click', (e) => {
                if (!button.classList.contains('no-loading')) {
                    button.classList.add('loading');

                    setTimeout(() => {
                        button.classList.remove('loading');
                    }, 2000);
                }
            });
        });
    }

    // Keyboard Shortcuts
    initKeyboardShortcuts() {
        document.addEventListener('keydown', (e) => {
            // Ctrl/Cmd + K for search (if search exists)
            if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                e.preventDefault();
                const searchInput = document.querySelector('input[type="search"], input[placeholder*="بحث"]');
                if (searchInput) {
                    searchInput.focus();
                }
            }

            // Ctrl/Cmd + / for help
            if ((e.ctrlKey || e.metaKey) && e.key === '/') {
                e.preventDefault();
                const helpLink = document.querySelector('a[href*="help"]');
                if (helpLink) {
                    helpLink.click();
                }
            }

            // Alt + D for dashboard
            if (e.altKey && e.key === 'd') {
                e.preventDefault();
                const dashboardLink = document.querySelector('a[href*="dashboard"]');
                if (dashboardLink) {
                    dashboardLink.click();
                }
            }
        });
    }

    // Utility Methods
    showAlert(message, type = 'info') {
        const alert = document.createElement('div');
        alert.className = `alert alert-${type} fixed top-4 right-4 z-50 max-w-sm`;
        alert.innerHTML = `
            <div class="flex items-center gap-3">
                <i class="fas fa-${this.getAlertIcon(type)}"></i>
                <span>${message}</span>
                <button onclick="this.parentElement.parentElement.remove()" class="mr-auto">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        `;

        document.body.appendChild(alert);

        // Auto-remove after 5 seconds
        setTimeout(() => {
            if (alert.parentNode) {
                alert.style.opacity = '0';
                alert.style.transform = 'translateX(100%)';
                setTimeout(() => alert.remove(), 300);
            }
        }, 5000);
    }

    getAlertIcon(type) {
        const icons = {
            success: 'check-circle',
            warning: 'exclamation-triangle',
            danger: 'exclamation-circle',
            info: 'info-circle'
        };
        return icons[type] || 'info-circle';
    }

    // Smooth scroll to element
    scrollTo(element) {
        if (typeof element === 'string') {
            element = document.querySelector(element);
        }

        if (element) {
            element.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    }
}

// Global functions for backward compatibility
window.toggleDropdown = function(id) {
    if (window.adminPanel) {
        window.adminPanel.toggleDropdown(id);
    }
};

window.showAlert = function(message, type) {
    if (window.adminPanel) {
        window.adminPanel.showAlert(message, type);
    }
};

// Initialize when DOM is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        window.adminPanel = new AdminPanel();
    });
} else {
    window.adminPanel = new AdminPanel();
}

// Export for module systems
if (typeof module !== 'undefined' && module.exports) {
    module.exports = AdminPanel;
}
