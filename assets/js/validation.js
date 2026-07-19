/**
 * E-Vaccination System - Form Validation
 * Client-side form validation utilities
 */

const Validator = {
    /**
     * Validate email
     */
    email: function(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    },
    
    /**
     * Validate phone number
     */
    phone: function(phone) {
        return /^[\+\d\s\-\(\)]{7,20}$/.test(phone);
    },
    
    /**
     * Validate password (min 6 characters)
     */
    password: function(password) {
        return password.length >= 6;
    },
    
    /**
     * Validate date
     */
    date: function(date) {
        return /^\d{4}-\d{2}-\d{2}$/.test(date) && !isNaN(new Date(date).getTime());
    },
    
    /**
     * Validate required field
     */
    required: function(value) {
        return value && value.trim().length > 0;
    },
    
    /**
     * Validate numeric
     */
    numeric: function(value) {
        return /^\d+$/.test(value);
    },
    
    /**
     * Validate length
     */
    length: function(value, min, max) {
        const len = value.trim().length;
        return len >= min && len <= max;
    },
    
    /**
     * Validate confirm password
     */
    confirm: function(password, confirm) {
        return password === confirm;
    }
};

/**
 * Form validation binder
 */
function bindValidation(formId, rules) {
    const form = document.getElementById(formId);
    if (!form) return;
    
    form.addEventListener('submit', function(e) {
        let valid = true;
        const errors = [];
        
        for (const [field, fieldRules] of Object.entries(rules)) {
            const input = form.querySelector(`[name="${field}"]`);
            if (!input) continue;
            
            const value = input.value;
            let fieldValid = true;
            
            for (const [rule, params] of Object.entries(fieldRules)) {
                let isValid = true;
                
                switch (rule) {
                    case 'required':
                        isValid = Validator.required(value);
                        break;
                    case 'email':
                        isValid = Validator.email(value);
                        break;
                    case 'phone':
                        isValid = Validator.phone(value);
                        break;
                    case 'password':
                        isValid = Validator.password(value);
                        break;
                    case 'date':
                        isValid = Validator.date(value);
                        break;
                    case 'numeric':
                        isValid = Validator.numeric(value);
                        break;
                    case 'length':
                        isValid = Validator.length(value, params[0], params[1]);
                        break;
                    case 'confirm':
                        const confirmInput = form.querySelector(`[name="${params}"]`);
                        isValid = confirmInput && Validator.confirm(value, confirmInput.value);
                        break;
                }
                
                if (!isValid) {
                    fieldValid = false;
                    input.style.borderColor = 'var(--danger)';
                    errors.push(`${field}: ${rule} validation failed`);
                }
            }
            
            if (fieldValid) {
                input.style.borderColor = '';
            }
            
            if (!fieldValid) valid = false;
        }
        
        if (!valid) {
            e.preventDefault();
            showToast('Please fix the errors in the form', 'error');
        }
    });
    
    // Clear errors on input
    form.querySelectorAll('input, select, textarea').forEach(input => {
        input.addEventListener('input', function() {
            this.style.borderColor = '';
        });
    });
}