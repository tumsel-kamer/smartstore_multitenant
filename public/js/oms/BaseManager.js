/**
 * BaseManager - Base class for order management functionality
 * Provides common utilities and storage methods
 */
class BaseManager {
    constructor() {
        this.debugMode = false;
        this.notifications = [];
        this.config = {};
    }

    /**
     * Initialize the manager with configuration
     */
    init(config = {}) {
        this.config = { ...this.config, ...config };
        this.debug('BaseManager initialized');
    }

    /**
     * Debug logging
     */
    debug(...args) {
        if (this.debugMode) {
            console.log('[BaseManager]', ...args);
        }
    }

    /**
     * Show notification to user
     */
    showNotification(message, type = 'info', duration = 3000) {
        // Try to use SweetAlert2 if available
        if (typeof Swal !== 'undefined') {
            const icon = type === 'error' ? 'error' : 
                        type === 'warning' ? 'warning' : 
                        type === 'success' ? 'success' : 'info';
            
            Swal.fire({
                icon: icon,
                text: message,
                timer: duration,
                showConfirmButton: false,
                toast: true,
                position: 'top-end'
            });
        } else {
            // Fallback to browser alert
            alert(`${type.toUpperCase()}: ${message}`);
        }

        this.notifications.push({
            message,
            type,
            timestamp: new Date()
        });
    }

    /**
     * Format currency for display
     */
    formatCurrency(amount, currency = 'FCFA') {
        if (isNaN(amount)) return '0,00 ' + currency;
        
        return amount.toLocaleString('fr-FR', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        }) + ' ' + currency;
    }

    /**
     * Validate form using HTML5 validation
     */
    validateForm(form) {
        if (!form) return false;
        
        // Trigger HTML5 validation
        if (form.checkValidity && !form.checkValidity()) {
            form.reportValidity();
            return false;
        }
        
        return true;
    }

    /**
     * Safe localStorage operations
     */
    saveToStorage(key, data) {
        try {
            const serialized = JSON.stringify(data);
            localStorage.setItem(key, serialized);
            return true;
        } catch (error) {
            this.debug('Storage save failed:', error);
            return false;
        }
    }

    loadFromStorage(key) {
        try {
            const data = localStorage.getItem(key);
            return data ? JSON.parse(data) : null;
        } catch (error) {
            this.debug('Storage load failed:', error);
            return null;
        }
    }

    removeFromStorage(key) {
        try {
            localStorage.removeItem(key);
            return true;
        } catch (error) {
            this.debug('Storage remove failed:', error);
            return false;
        }
    }

    /**
     * Debounce function calls
     */
    debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    /**
     * Throttle function calls
     */
    throttle(func, limit) {
        let inThrottle;
        return function(...args) {
            if (!inThrottle) {
                func.apply(this, args);
                inThrottle = true;
                setTimeout(() => inThrottle = false, limit);
            }
        };
    }

    /**
     * Make AJAX requests with error handling
     */
    async makeRequest(url, options = {}) {
        const defaultOptions = {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        };

        // Add CSRF token if available
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ||
                         document.querySelector('input[name="_token"]')?.value;
        
        if (csrfToken) {
            defaultOptions.headers['X-CSRF-TOKEN'] = csrfToken;
        }

        try {
            const response = await fetch(url, { ...defaultOptions, ...options });
            
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            
            const contentType = response.headers.get('content-type');
            if (contentType && contentType.includes('application/json')) {
                return await response.json();
            } else {
                return await response.text();
            }
        } catch (error) {
            this.debug('Request failed:', error);
            throw error;
        }
    }

    /**
     * Utility to safely get element by ID
     */
    getElement(id) {
        const element = document.getElementById(id);
        if (!element) {
            this.debug(`Element with ID '${id}' not found`);
        }
        return element;
    }

    /**
     * Utility to safely set element content
     */
    setElementContent(id, content, property = 'textContent') {
        const element = this.getElement(id);
        if (element) {
            element[property] = content;
        }
    }

    /**
     * Event listener helper with cleanup tracking
     */
    addEventListener(element, event, handler, options = {}) {
        if (!element) return null;
        
        element.addEventListener(event, handler, options);
        
        // Return cleanup function
        return () => element.removeEventListener(event, handler, options);
    }

    /**
     * Clean up resources (to be overridden by subclasses)
     */
    destroy() {
        this.debug('BaseManager destroyed');
    }

    /**
     * Get configuration value with default
     */
    getConfig(key, defaultValue = null) {
        return this.config[key] !== undefined ? this.config[key] : defaultValue;
    }

    /**
     * Set configuration value
     */
    setConfig(key, value) {
        this.config[key] = value;
    }

    /**
     * Check if browser supports required features
     */
    checkBrowserSupport() {
        const required = [
            'JSON',
            'localStorage', 
            'fetch',
            'Promise'
        ];
        
        const unsupported = required.filter(feature => 
            typeof window[feature] === 'undefined'
        );
        
        if (unsupported.length > 0) {
            this.debug('Unsupported features:', unsupported);
            return false;
        }
        
        return true;
    }

    /**
     * Escape HTML to prevent XSS
     */
    escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    /**
     * Generate unique ID
     */
    generateId(prefix = 'id') {
        return `${prefix}-${Date.now()}-${Math.random().toString(36).substr(2, 9)}`;
    }

    /**
     * Deep clone object
     */
    deepClone(obj) {
        try {
            return JSON.parse(JSON.stringify(obj));
        } catch (error) {
            this.debug('Deep clone failed:', error);
            return obj;
        }
    }

    /**
     * Check if object is empty
     */
    isEmpty(obj) {
        return obj === null || 
               obj === undefined || 
               (Array.isArray(obj) && obj.length === 0) ||
               (typeof obj === 'object' && Object.keys(obj).length === 0) ||
               (typeof obj === 'string' && obj.trim() === '');
    }
}