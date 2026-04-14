/**
 * =====================================================
 * BizSuite OMS — Registration Page Script
 * Author: Senior Frontend Developer
 * Version: 1.0
 * =====================================================
 */

'use strict';

/* =====================================================
   STATE
   ===================================================== */
let currentStep = 1;
const TOTAL_STEPS = 3;


/* =====================================================
   DOM READY
   ===================================================== */
document.addEventListener('DOMContentLoaded', () => {
    initInputListeners();
    initSubdomainPreview();
    initPasswordStrength();
    initFormSubmit();
    initPhoneFilter();
    renderStep(1);
});


/* =====================================================
   STEP NAVIGATION
   ===================================================== */

/**
 * Move to a specific step (1, 2, or 3)
 * Validates the current step before advancing
 */
function goToStep(targetStep) {
    // Validate current step before going forward
    if (targetStep > currentStep) {
        if (!validateStep(currentStep)) return;
    }

    // Hide current step
    const currentEl = document.getElementById(`formStep${currentStep}`);
    if (currentEl) currentEl.classList.remove('active');

    // Show target step
    const targetEl = document.getElementById(`formStep${targetStep}`);
    if (targetEl) targetEl.classList.add('active');

    // Update step indicators
    updateStepIndicator(currentStep, targetStep);

    currentStep = targetStep;

    // Smooth scroll to top of card on mobile
    const card = document.querySelector('.form-card');
    if (card) card.scrollIntoView({ behavior: 'smooth', block: 'start' });

    // Re-initialize feather icons for newly visible step
    if (typeof feather !== 'undefined') feather.replace();
}

/**
 * Render the initial step state
 */
function renderStep(step) {
    document.getElementById(`formStep${step}`).classList.add('active');
    updateStepIndicator(null, step);
}

/**
 * Update the step dots + connecting lines
 */
function updateStepIndicator(fromStep, toStep) {
    for (let i = 1; i <= TOTAL_STEPS; i++) {
        const dot = document.getElementById(`step-dot-${i}`);
        if (!dot) continue;

        dot.classList.remove('active', 'completed');

        if (i < toStep) {
            dot.classList.add('completed');
            // Update dot inner icon to checkmark
            dot.querySelector('.step-dot').innerHTML = '✓';
        } else if (i === toStep) {
            dot.classList.add('active');
            dot.querySelector('.step-dot').textContent = i;
        } else {
            dot.querySelector('.step-dot').textContent = i;
        }
    }

    // Update connecting lines
    const lines = document.querySelectorAll('.step-line');
    lines.forEach((line, idx) => {
        line.classList.toggle('filled', idx < toStep - 1);
    });
}


/* =====================================================
   VALIDATION
   ===================================================== */

/**
 * Validate a specific step's fields
 * Returns true if all valid
 */
function validateStep(step) {
    let isValid = true;

    if (step === 1) {
        if (!validateField('fullName',  v => v.trim().length >= 2,         'Please enter your full name (min. 2 characters).')) isValid = false;
        if (!validateField('email',     v => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v), 'Please enter a valid email address.')) isValid = false;
        if (!validateField('phone',     v => /^3[0-9]{9}$/.test(v.replace(/\s/g, '')), 'Enter a valid number (e.g. 3001234567).')) isValid = false;
    }

    if (step === 2) {
        if (!validateField('companyName', v => v.trim().length >= 2,       'Please enter your company name.')) isValid = false;
        if (!validateField('subdomain',   v => /^[a-z0-9-]{3,}$/.test(v), 'Use lowercase letters, numbers, hyphens (min. 3 chars).')) isValid = false;
    }

    if (step === 3) {
        const pw = document.getElementById('password').value;
        if (!validateField('password', v => v.length >= 8 && /[A-Z]/.test(v) && /[0-9]/.test(v) && /[^A-Za-z0-9]/.test(v),
            'Password must be 8+ chars, include uppercase, number & special char.')) isValid = false;
        if (!validateField('confirmPassword', v => v === pw && v.length > 0, 'Passwords do not match.')) isValid = false;

        const terms = document.getElementById('agreeTerms');
        if (!terms.checked) {
            showError('error-terms', 'You must agree to the Terms & Privacy Policy.');
            isValid = false;
        } else {
            hideError('error-terms');
        }
    }

    return isValid;
}

/**
 * Generic field validator
 * @param {string} fieldId
 * @param {Function} rule - returns true if valid
 * @param {string} errorMsg
 */
function validateField(fieldId, rule, errorMsg) {
    const input  = document.getElementById(fieldId);
    const group  = document.getElementById(`group-${getGroupId(fieldId)}`);
    const errEl  = document.getElementById(`error-${getGroupId(fieldId)}`);

    if (!input) return true;

    const value = input.value;

    if (rule(value)) {
        setValid(group, errEl);
        return true;
    } else {
        setError(group, errEl, errorMsg);
        input.focus();
        return false;
    }
}

/**
 * Map field IDs to group IDs
 */
function getGroupId(fieldId) {
    const map = {
        fullName:        'name',
        email:           'email',
        phone:           'phone',
        companyName:     'company',
        subdomain:       'subdomain',
        password:        'password',
        confirmPassword: 'confirm',
    };
    return map[fieldId] || fieldId;
}

function setValid(group, errEl) {
    if (group) { group.classList.remove('error'); group.classList.add('valid'); }
    if (errEl) errEl.textContent = '';
}

function setError(group, errEl, msg) {
    if (group) { group.classList.remove('valid'); group.classList.add('error'); }
    if (errEl) errEl.textContent = msg;
}

function showError(errId, msg) {
    const el = document.getElementById(errId);
    if (el) el.textContent = msg;
}

function hideError(errId) {
    const el = document.getElementById(errId);
    if (el) el.textContent = '';
}


/* =====================================================
   REAL-TIME INPUT LISTENERS
   ===================================================== */
function initInputListeners() {
    const fields = [
        { id: 'fullName',        rule: v => v.trim().length >= 2,                                                             err: 'Min. 2 characters required.' },
        { id: 'email',           rule: v => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v),                                            err: 'Enter a valid email address.' },
        { id: 'phone',           rule: v => /^3[0-9]{9}$/.test(v.replace(/\s/g, '')),                                        err: 'Enter valid number (e.g. 3001234567).' },
        { id: 'companyName',     rule: v => v.trim().length >= 2,                                                             err: 'Company name is required.' },
        { id: 'subdomain',       rule: v => /^[a-z0-9-]{3,}$/.test(v),                                                       err: 'Lowercase letters, numbers, hyphens only (min. 3).' },
        { id: 'confirmPassword', rule: v => { const pw = document.getElementById('password').value; return v === pw && v.length > 0; }, err: 'Passwords do not match.' },
    ];

    fields.forEach(({ id, rule, err }) => {
        const input = document.getElementById(id);
        if (!input) return;

        const groupKey = getGroupId(id);
        const group    = document.getElementById(`group-${groupKey}`);
        const errEl    = document.getElementById(`error-${groupKey}`);

        // Validate on blur
        input.addEventListener('blur', () => {
            if (input.value.trim() === '') {
                // Clear state if empty on blur (don't show error unless tried)
                return;
            }
            rule(input.value) ? setValid(group, errEl) : setError(group, errEl, err);
        });

        // Clear error on input
        input.addEventListener('input', () => {
            if (group && group.classList.contains('error')) {
                if (rule(input.value)) setValid(group, errEl);
            }
        });
    });

    // Terms checkbox
    const terms = document.getElementById('agreeTerms');
    if (terms) {
        terms.addEventListener('change', () => {
            if (terms.checked) hideError('error-terms');
        });
    }
}


/* =====================================================
   PHONE NUMBER FILTER
   ===================================================== */
function initPhoneFilter() {
    const phone = document.getElementById('phone');
    if (!phone) return;

    phone.addEventListener('input', () => {
        // Only allow digits and spaces
        phone.value = phone.value.replace(/[^0-9\s]/g, '');
    });

    phone.addEventListener('keydown', (e) => {
        // Allow: backspace, delete, tab, escape, enter, arrows
        const allowed = ['Backspace','Delete','Tab','Escape','Enter','ArrowLeft','ArrowRight','ArrowUp','ArrowDown','Home','End'];
        if (allowed.includes(e.key) || (e.ctrlKey && ['a','c','v','x'].includes(e.key.toLowerCase()))) return;
        // Block non-numeric
        if (!/^[0-9]$/.test(e.key)) e.preventDefault();
    });
}


/* =====================================================
   SUBDOMAIN PREVIEW
   ===================================================== */
function initSubdomainPreview() {
    const subInput  = document.getElementById('subdomain');
    const preview   = document.getElementById('previewText');
    const compInput = document.getElementById('companyName');

    if (!subInput || !preview) return;

    // Auto-generate subdomain from company name
    if (compInput) {
        compInput.addEventListener('input', () => {
            if (subInput.value === '') {
                const slug = generateSlug(compInput.value);
                subInput.value = slug;
                updateSubdomainPreview(slug, preview);
            }
        });
    }

    subInput.addEventListener('input', () => {
        // Only lowercase + hyphens + numbers
        subInput.value = subInput.value.toLowerCase().replace(/[^a-z0-9-]/g, '');
        updateSubdomainPreview(subInput.value, preview);
    });
}

function generateSlug(text) {
    return text
        .toLowerCase()
        .trim()
        .replace(/[^a-z0-9\s-]/g, '')
        .replace(/\s+/g, '-')
        .replace(/-+/g, '-')
        .slice(0, 30);
}

function updateSubdomainPreview(value, previewEl) {
    const display = value || 'yourcompany';
    previewEl.innerHTML = `Your URL: <strong>${display}.bizsuite.io</strong>`;
}


/* =====================================================
   PASSWORD STRENGTH METER
   ===================================================== */
function initPasswordStrength() {
    const passInput = document.getElementById('password');
    if (!passInput) return;

    passInput.addEventListener('input', () => {
        const val = passInput.value;
        const score = computeStrength(val);
        renderStrength(score);
        renderRequirements(val);

        // Also re-validate confirm password if it has a value
        const confirm = document.getElementById('confirmPassword');
        if (confirm && confirm.value) {
            const group = document.getElementById('group-confirm');
            const errEl = document.getElementById('error-confirm');
            confirm.value === val ? setValid(group, errEl) : setError(group, errEl, 'Passwords do not match.');
        }
    });
}

/**
 * Compute password strength score (0–4)
 */
function computeStrength(pw) {
    let score = 0;
    if (pw.length >= 8)                 score++;
    if (/[A-Z]/.test(pw))              score++;
    if (/[0-9]/.test(pw))              score++;
    if (/[^A-Za-z0-9]/.test(pw))      score++;
    return score;
}

/**
 * Render strength bars & label
 */
function renderStrength(score) {
    const bars  = [1,2,3,4].map(i => document.getElementById(`bar${i}`));
    const label = document.getElementById('strengthLabel');

    const config = [
        { fill: 0,   text: 'Enter a password', color: '' },
        { fill: 1,   text: 'Too Weak',          color: 'weak' },
        { fill: 2,   text: 'Fair',               color: 'fair' },
        { fill: 3,   text: 'Good',               color: 'good' },
        { fill: 4,   text: 'Strong!',            color: 'strong' },
    ];

    const current = config[score];

    bars.forEach((bar, i) => {
        bar.className = 'strength-bar';
        if (i < score) bar.classList.add(current.color);
    });

    if (label) {
        label.textContent = current.text;
        label.style.color = {
            '': 'var(--text-muted)',
            weak: 'var(--danger)',
            fair: 'var(--warning)',
            good: 'var(--info)',
            strong: 'var(--success)',
        }[current.color] || 'var(--text-muted)';
    }
}

/**
 * Render individual password requirement items
 */
function renderRequirements(pw) {
    const checks = [
        { id: 'req-length',  met: pw.length >= 8 },
        { id: 'req-upper',   met: /[A-Z]/.test(pw) },
        { id: 'req-number',  met: /[0-9]/.test(pw) },
        { id: 'req-special', met: /[^A-Za-z0-9]/.test(pw) },
    ];

    checks.forEach(({ id, met }) => {
        const el = document.getElementById(id);
        if (!el) return;

        el.classList.toggle('met', met);

        const icon = el.querySelector('.req-icon');
        if (icon) {
            // Swap feather icon
            icon.setAttribute('data-feather', met ? 'check-circle' : 'x-circle');
        }
    });

    // Re-render feather icons
    if (typeof feather !== 'undefined') feather.replace({ class: 'req-icon' });
}


/* =====================================================
   PASSWORD TOGGLE (Show/Hide)
   ===================================================== */
function togglePass(fieldId, iconId) {
    const input = document.getElementById(fieldId);
    const icon  = document.getElementById(iconId);
    if (!input) return;

    if (input.type === 'password') {
        input.type = 'text';
        if (icon) {
            icon.setAttribute('data-feather', 'eye-off');
            if (typeof feather !== 'undefined') feather.replace();
        }
    } else {
        input.type = 'password';
        if (icon) {
            icon.setAttribute('data-feather', 'eye');
            if (typeof feather !== 'undefined') feather.replace();
        }
    }
}


/* =====================================================
   FORM SUBMISSION
   ===================================================== */
function initFormSubmit() {
    const form = document.getElementById('registrationForm');
    if (!form) return;

    form.addEventListener('submit', async (e) => {
        e.preventDefault();

        if (!validateStep(3)) return;

        // Show loading state
        const submitBtn = document.getElementById('submitBtn');
        submitBtn.classList.add('loading');

        // Simulate API call (1.8 seconds)
        await simulateApiCall(1800);

        // Collect form data
        const email    = document.getElementById('email').value;
        const domain   = document.getElementById('subdomain').value || 'yourcompany';

        // Update success state with real values
        const successEmailEl  = document.getElementById('successEmail');
        const successDomainEl = document.getElementById('successDomain');
        if (successEmailEl)  successEmailEl.textContent  = email;
        if (successDomainEl) successDomainEl.textContent = `${domain}.bizsuite.io`;

        // Remove loading
        submitBtn.classList.remove('loading');

        // Show success
        showSuccessState();
        showToast();
    });
}

/**
 * Simulate async API delay
 */
function simulateApiCall(ms) {
    return new Promise(resolve => setTimeout(resolve, ms));
}

/**
 * Show success state, hide the form
 */
function showSuccessState() {
    const form      = document.getElementById('registrationForm');
    const steps     = document.querySelector('.step-indicator');
    const stepHead  = document.querySelector('.step-heading');
    const success   = document.getElementById('successState');

    if (form)    form.style.display    = 'none';
    if (steps)   steps.style.display   = 'none';
    if (success) success.classList.add('visible');

    // Re-init feather
    if (typeof feather !== 'undefined') feather.replace();
}

/**
 * Show toast notification
 */
function showToast() {
    const toast = document.getElementById('toast');
    if (!toast) return;

    toast.classList.add('show');

    setTimeout(() => {
        toast.classList.remove('show');
    }, 4000);
}


/* =====================================================
   UTILITY — Debounce
   ===================================================== */
function debounce(fn, delay) {
    let timer;
    return function (...args) {
        clearTimeout(timer);
        timer = setTimeout(() => fn.apply(this, args), delay);
    };
}


/* =====================================================
   MICRO-INTERACTIONS
   ===================================================== */

// Add subtle focus ripple effect on inputs
document.addEventListener('focusin', (e) => {
    if (e.target.classList.contains('form-input')) {
        e.target.parentElement.style.transform = 'scale(1.005)';
    }
});

document.addEventListener('focusout', (e) => {
    if (e.target.classList.contains('form-input')) {
        e.target.parentElement.style.transform = 'scale(1)';
    }
});


/* =====================================================
   ANIMATED CHART BARS (Left Panel)
   ===================================================== */
window.addEventListener('load', () => {
    // Animate the mockup chart bars on load
    const bars = document.querySelectorAll('.bar');
    bars.forEach((bar, i) => {
        const targetHeight = bar.style.height;
        bar.style.height = '0%';
        bar.style.transition = `height 0.6s cubic-bezier(0.34, 1.56, 0.64, 1) ${i * 0.08}s`;
        setTimeout(() => {
            bar.style.height = targetHeight;
        }, 400);
    });
});
