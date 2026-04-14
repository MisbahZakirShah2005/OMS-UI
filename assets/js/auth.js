// /* ============================================================
//    OMS SaaS Authentication UI - Global JavaScript
//    Author: Senior Frontend Developer
//    Description: Form validation, dark mode, UX interactions
//    ============================================================ */

// 'use strict';

// /* ============================================================
//    CONSTANTS
//    ============================================================ */
// const BASE_DOMAIN = 'deeptalkintuitivereadings.com';
// const THEME_KEY   = 'oms_theme';

// /* ============================================================
//    DARK MODE MANAGER
//    ============================================================ */
// const ThemeManager = {
//   /**
//    * Initialize theme from localStorage or system preference
//    */
//   init() {
//     const saved = localStorage.getItem(THEME_KEY);
//     const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
//     const theme = saved || (prefersDark ? 'dark' : 'light');
//     this.apply(theme);
//     this.updateToggleButton(theme);
//   },

//   /**
//    * Apply theme to document root
//    * @param {string} theme - 'light' | 'dark'
//    */
//   apply(theme) {
//     document.documentElement.setAttribute('data-theme', theme);
//     localStorage.setItem(THEME_KEY, theme);
//   },

//   /**
//    * Toggle between light and dark
//    */
//   toggle() {
//     const current = document.documentElement.getAttribute('data-theme');
//     const next    = current === 'dark' ? 'light' : 'dark';
//     this.apply(next);
//     this.updateToggleButton(next);
//   },

//   /**
//    * Update toggle button icon and aria-label
//    * @param {string} theme
//    */
//   updateToggleButton(theme) {
//     const btn = document.querySelector('.dark-mode-toggle');
//     if (!btn) return;
//     btn.innerHTML        = theme === 'dark' ? '☀️' : '🌙';
//     btn.setAttribute('aria-label', theme === 'dark' ? 'Switch to light mode' : 'Switch to dark mode');
//     btn.title = theme === 'dark' ? 'Switch to Light Mode' : 'Switch to Dark Mode';
//   }
// };

// /* ============================================================
//    VALIDATOR UTILITY
//    ============================================================ */
// const Validator = {
//   /**
//    * Check if value is non-empty
//    */
//   isRequired(value) {
//     return value.trim().length > 0;
//   },

//   /**
//    * Validate email format
//    */
//   isEmail(value) {
//     return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value.trim());
//   },

//   /**
//    * Validate phone number (basic)
//    */
//   isPhone(value) {
//     return /^\d{7,15}$/.test(value.replace(/[\s\-().]/g, ''));
//   },

//   /**
//    * Validate minimum length
//    */
//   minLength(value, min) {
//     return value.trim().length >= min;
//   },

//   /**
//    * Validate domain slug (alphanumeric + hyphens, no leading/trailing hyphens)
//    */
//   isDomainSlug(value) {
//     return /^[a-z0-9][a-z0-9\-]*[a-z0-9]$/.test(value.toLowerCase()) || /^[a-z0-9]$/.test(value.toLowerCase());
//   },

//   /**
//    * Check two values match
//    */
//   matches(a, b) {
//     return a === b;
//   }
// };

// /* ============================================================
//    FIELD ERROR HELPERS
//    ============================================================ */

// /**
//  * Mark a field as invalid and show error message
//  * @param {HTMLElement} input
//  * @param {string} message
//  */
// function showFieldError(input, message) {
//   input.classList.add('error');
//   input.classList.remove('success');

//   // Handle phone-input-group wrapper
//   const phoneGroup = input.closest('.phone-input-group');
//   if (phoneGroup) phoneGroup.classList.add('error');

//   let errorEl = input.closest('.form-group').querySelector('.field-error');
//   if (errorEl) {
//     errorEl.innerHTML = `<span>⚠</span> ${message}`;
//     errorEl.classList.add('visible');
//   }
// }

// /**
//  * Mark a field as valid and hide error message
//  * @param {HTMLElement} input
//  */
// function clearFieldError(input) {
//   input.classList.remove('error');
//   input.classList.add('success');

//   const phoneGroup = input.closest('.phone-input-group');
//   if (phoneGroup) phoneGroup.classList.remove('error');

//   let errorEl = input.closest('.form-group')?.querySelector('.field-error');
//   if (errorEl) {
//     errorEl.classList.remove('visible');
//     errorEl.innerHTML = '';
//   }
// }

// /**
//  * Reset a field to neutral state
//  * @param {HTMLElement} input
//  */
// function resetFieldState(input) {
//   input.classList.remove('error', 'success');
//   const phoneGroup = input.closest('.phone-input-group');
//   if (phoneGroup) phoneGroup.classList.remove('error');

//   let errorEl = input.closest('.form-group')?.querySelector('.field-error');
//   if (errorEl) {
//     errorEl.classList.remove('visible');
//     errorEl.innerHTML = '';
//   }
// }

// /* ============================================================
//    ALERT BANNER HELPERS
//    ============================================================ */

// /**
//  * Show a global alert banner
//  * @param {string} type  - 'error' | 'success'
//  * @param {string} message
//  */
// function showAlert(type, message) {
//   const alert = document.querySelector('.alert');
//   if (!alert) return;

//   alert.className = `alert alert-${type} visible`;
//   alert.innerHTML = `
//     <span class="alert-icon">${type === 'error' ? '🚫' : '✅'}</span>
//     <span>${message}</span>
//   `;

//   // Auto-dismiss success messages
//   if (type === 'success') {
//     setTimeout(() => hideAlert(), 4000);
//   }
// }

// /**
//  * Hide the global alert banner
//  */
// function hideAlert() {
//   const alert = document.querySelector('.alert');
//   if (alert) {
//     alert.classList.remove('visible');
//     alert.className = 'alert';
//   }
// }

// /* ============================================================
//    BUTTON LOADING STATE
//    ============================================================ */

// /**
//  * Set button into loading state
//  * @param {HTMLButtonElement} btn
//  * @param {string} loadingText
//  */
// function setButtonLoading(btn, loadingText = 'Processing...') {
//   btn.classList.add('loading');
//   btn.disabled = true;
//   const spinner = btn.querySelector('.btn-spinner');
//   if (spinner) {
//     spinner.innerHTML = `<div class="spinner-ring"></div><span>${loadingText}</span>`;
//   }
// }

// /**
//  * Reset button from loading state
//  * @param {HTMLButtonElement} btn
//  */
// function resetButton(btn) {
//   btn.classList.remove('loading');
//   btn.disabled = false;
//   const spinner = btn.querySelector('.btn-spinner');
//   if (spinner) spinner.innerHTML = '';
// }

// /* ============================================================
//    DOMAIN INPUT SCREEN (domain.html)
//    ============================================================ */
// function initDomainScreen() {
//   const form         = document.getElementById('domainForm');
//   const domainInput  = document.getElementById('domainName');
//   const previewText  = document.getElementById('domainPreviewText');
//   const submitBtn    = document.getElementById('domainSubmitBtn');

//   if (!form) return;

//   /* Live preview update */
//   domainInput.addEventListener('input', () => {
//     const raw   = domainInput.value.trim().toLowerCase().replace(/[^a-z0-9\-]/g, '');
//     const slug  = raw || 'yourstore';
//     previewText.innerHTML = `<strong>${slug}</strong>.${BASE_DOMAIN}`;

//     if (domainInput.value.trim()) {
//       resetFieldState(domainInput);
//       hideAlert();
//     }
//   });

//   /* Real-time validation on blur */
//   domainInput.addEventListener('blur', () => {
//     validateDomainField(domainInput);
//   });

//   /* Form submit */
//   form.addEventListener('submit', (e) => {
//     e.preventDefault();
//     hideAlert();

//     const isValid = validateDomainField(domainInput);
//     if (!isValid) return;

//     const slug = domainInput.value.trim().toLowerCase();
//     setButtonLoading(submitBtn, 'Finding your store...');

//     /* Simulate async lookup */
//     setTimeout(() => {
//       resetButton(submitBtn);

//       /* For demo: treat 'notfound' as an invalid store */
//       if (slug === 'notfound') {
//         showAlert('error', "We couldn't find a store with that name. Please check and try again.");
//         showFieldError(domainInput, 'Store not found.');
//         return;
//       }

//       /* Store the tenant in sessionStorage and redirect */
//       sessionStorage.setItem('oms_tenant', slug);
//       sessionStorage.setItem('oms_tenant_domain', `${slug}.${BASE_DOMAIN}`);
//       showAlert('success', `Store found! Redirecting to ${slug}.${BASE_DOMAIN}...`);

//       setTimeout(() => { window.location.href = 'login.html'; }, 1200);
//     }, 1600);
//   });

//   /**
//    * Validate the domain input field
//    * @param {HTMLInputElement} input
//    * @returns {boolean}
//    */
//   function validateDomainField(input) {
//     const value = input.value.trim();

//     if (!Validator.isRequired(value)) {
//       showFieldError(input, 'Store domain is required.');
//       return false;
//     }

//     if (!Validator.isDomainSlug(value)) {
//       showFieldError(input, 'Only lowercase letters, numbers, and hyphens are allowed.');
//       return false;
//     }

//     if (!Validator.minLength(value, 2)) {
//       showFieldError(input, 'Domain must be at least 2 characters long.');
//       return false;
//     }

//     clearFieldError(input);
//     return true;
//   }
// }

// /* ============================================================
//    LOGIN SCREEN (login.html)
//    ============================================================ */
// function initLoginScreen() {
//   const form        = document.getElementById('loginForm');
//   const emailInput  = document.getElementById('loginEmail');
//   const passInput   = document.getElementById('loginPassword');
//   const rememberBox = document.getElementById('rememberMe');
//   const submitBtn   = document.getElementById('loginSubmitBtn');
//   const togglePass  = document.getElementById('togglePassword');
//   const tenantBadge = document.getElementById('tenantBadge');

//   if (!form) return;

//   /* Show tenant info if available */
//   const tenant = sessionStorage.getItem('oms_tenant');
//   if (tenant && tenantBadge) {
//     tenantBadge.textContent = `${tenant}.${BASE_DOMAIN}`;
//     tenantBadge.closest('.tenant-info')?.classList.remove('hidden');
//   }

//   /* Password visibility toggle */
//   if (togglePass) {
//     togglePass.addEventListener('click', () => {
//       const isPass = passInput.type === 'password';
//       passInput.type = isPass ? 'text' : 'password';
//       togglePass.innerHTML = isPass ? '🙈' : '👁️';
//       togglePass.setAttribute('aria-label', isPass ? 'Hide password' : 'Show password');
//     });
//   }

//   /* Remember me custom checkbox */
//   if (rememberBox) {
//     rememberBox.addEventListener('click', () => {
//       rememberBox.classList.toggle('checked');
//     });
//   }

//   /* Real-time validation */
//   emailInput.addEventListener('blur', () => validateEmail(emailInput));
//   passInput.addEventListener('blur',  () => validatePassword(passInput));
//   emailInput.addEventListener('input', () => { if (emailInput.classList.contains('error')) resetFieldState(emailInput); });
//   passInput.addEventListener('input',  () => { if (passInput.classList.contains('error'))  resetFieldState(passInput); });

//   /* Form submit */
//   form.addEventListener('submit', (e) => {
//     e.preventDefault();
//     hideAlert();

//     const v1 = validateEmail(emailInput);
//     const v2 = validatePassword(passInput);
//     if (!v1 || !v2) return;

//     setButtonLoading(submitBtn, 'Signing in...');

//     setTimeout(() => {
//       resetButton(submitBtn);

//       /* Demo: block a specific test credential */
//       if (emailInput.value.trim() === 'wrong@test.com') {
//         showAlert('error', 'Invalid email or password. Please try again.');
//         return;
//       }

//       showAlert('success', 'Login successful! Redirecting to dashboard...');
//       const remember = rememberBox?.classList.contains('checked');
//       if (remember) localStorage.setItem('oms_remember_email', emailInput.value.trim());

//       /* In a real app → redirect to dashboard */
//       setTimeout(() => { showAlert('success', '🎉 Welcome to your OMS Dashboard! (Demo — no redirect)'); }, 1800);
//     }, 1800);
//   });

//   function validateEmail(input) {
//     const v = input.value.trim();
//     if (!Validator.isRequired(v)) { showFieldError(input, 'Email address is required.'); return false; }
//     if (!Validator.isEmail(v))    { showFieldError(input, 'Please enter a valid email address.'); return false; }
//     clearFieldError(input);
//     return true;
//   }

//   function validatePassword(input) {
//     const v = input.value;
//     if (!Validator.isRequired(v))    { showFieldError(input, 'Password is required.'); return false; }
//     if (!Validator.minLength(v, 6))  { showFieldError(input, 'Password must be at least 6 characters.'); return false; }
//     clearFieldError(input);
//     return true;
//   }
// }

// /* ============================================================
//    REGISTER SCREEN (register.html)
//    ============================================================ */
// function initRegisterScreen() {
//   const form              = document.getElementById('registerForm');
//   const fullNameInput     = document.getElementById('fullName');
//   const emailInput        = document.getElementById('regEmail');
//   const phoneInput        = document.getElementById('phone');
//   const companyInput      = document.getElementById('companyName');
//   const subdomainInput    = document.getElementById('companySubdomain');
//   const subdomainPreview  = document.getElementById('subdomainPreviewText');
//   const passwordInput     = document.getElementById('regPassword');
//   const confirmPassInput  = document.getElementById('confirmPassword');
//   const submitBtn         = document.getElementById('registerSubmitBtn');
//   const togglePass1       = document.getElementById('toggleRegPassword');
//   const togglePass2       = document.getElementById('toggleConfirmPassword');

//   if (!form) return;

//   /* --- Password visibility toggles --- */
//   [{ btn: togglePass1, input: passwordInput }, { btn: togglePass2, input: confirmPassInput }].forEach(({ btn, input }) => {
//     if (!btn || !input) return;
//     btn.addEventListener('click', () => {
//       const isPass = input.type === 'password';
//       input.type = isPass ? 'text' : 'password';
//       btn.innerHTML = isPass ? '🙈' : '👁️';
//     });
//   });

//   /* --- Subdomain auto-fill from company name --- */
//   if (companyInput && subdomainInput) {
//     companyInput.addEventListener('input', () => {
//       if (!subdomainInput.dataset.manuallyEdited) {
//         const auto = companyInput.value
//           .trim()
//           .toLowerCase()
//           .replace(/[^a-z0-9\s\-]/g, '')
//           .replace(/\s+/g, '-')
//           .replace(/-+/g, '-')
//           .slice(0, 40);
//         subdomainInput.value = auto;
//         updateSubdomainPreview(auto);
//       }
//     });
//   }

//   /* --- Subdomain live preview --- */
//   if (subdomainInput && subdomainPreview) {
//     subdomainInput.addEventListener('input', () => {
//       subdomainInput.dataset.manuallyEdited = 'true';
//       const slug = subdomainInput.value.trim().toLowerCase() || 'companyname';
//       updateSubdomainPreview(slug);
//       if (subdomainInput.classList.contains('error')) resetFieldState(subdomainInput);
//     });
//   }

//   function updateSubdomainPreview(slug) {
//     if (subdomainPreview) {
//       const cleanSlug = slug.replace(/[^a-z0-9\-]/g, '') || 'companyname';
//       subdomainPreview.innerHTML = `<strong>${cleanSlug}</strong>.${BASE_DOMAIN}`;
//     }
//   }

//   /* --- Password strength meter --- */
//   if (passwordInput) {
//     passwordInput.addEventListener('input', () => {
//       updatePasswordStrength(passwordInput.value);
//       if (passwordInput.classList.contains('error')) resetFieldState(passwordInput);
//     });
//   }

//   function updatePasswordStrength(password) {
//     const bars  = document.querySelectorAll('.strength-bar');
//     const label = document.querySelector('.strength-label');
//     if (!bars.length) return;

//     let score = 0;
//     if (password.length >= 8)               score++;
//     if (/[A-Z]/.test(password))             score++;
//     if (/[0-9]/.test(password))             score++;
//     if (/[^A-Za-z0-9]/.test(password))      score++;

//     const levels = ['', 'Weak', 'Fair', 'Good', 'Strong'];
//     const classes = ['', 'active-weak', 'active-fair', 'active-good', 'active-strong'];
//     const colors  = ['', '#ef4444', '#f59e0b', '#3b82f6', '#10b981'];

//     bars.forEach((bar, i) => {
//       bar.className = 'strength-bar';
//       if (i < score) bar.classList.add(classes[score]);
//     });

//     if (label) {
//       label.textContent = password.length > 0 ? `Strength: ${levels[score] || 'Very Weak'}` : '';
//       label.style.color = colors[score] || 'var(--text-muted)';
//     }
//   }

//   /* --- Blur validators --- */
//   fullNameInput?.addEventListener('blur',    () => validateFullName(fullNameInput));
//   emailInput?.addEventListener('blur',       () => validateRegEmail(emailInput));
//   phoneInput?.addEventListener('blur',       () => validatePhone(phoneInput));
//   companyInput?.addEventListener('blur',     () => validateCompany(companyInput));
//   subdomainInput?.addEventListener('blur',   () => validateSubdomain(subdomainInput));
//   passwordInput?.addEventListener('blur',    () => validateRegPassword(passwordInput));
//   confirmPassInput?.addEventListener('blur', () => validateConfirmPass(confirmPassInput, passwordInput));

//   /* --- Input reset on type --- */
//   [fullNameInput, emailInput, phoneInput, companyInput, subdomainInput, passwordInput, confirmPassInput].forEach(input => {
//     input?.addEventListener('input', () => {
//       if (input.classList.contains('error')) resetFieldState(input);
//     });
//   });

//   /* --- Form submit --- */
//   form.addEventListener('submit', (e) => {
//     e.preventDefault();
//     hideAlert();

//     const validations = [
//       validateFullName(fullNameInput),
//       validateRegEmail(emailInput),
//       validatePhone(phoneInput),
//       validateCompany(companyInput),
//       validateSubdomain(subdomainInput),
//       validateRegPassword(passwordInput),
//       validateConfirmPass(confirmPassInput, passwordInput)
//     ];

//     if (validations.includes(false)) {
//       showAlert('error', 'Please fix the errors below before submitting.');

//       /* Scroll to first error */
//       const firstError = form.querySelector('.form-control.error, .phone-input-group.error');
//       firstError?.scrollIntoView({ behavior: 'smooth', block: 'center' });
//       return;
//     }

//     setButtonLoading(submitBtn, 'Creating your account...');

//     setTimeout(() => {
//       resetButton(submitBtn);
//       showAlert('success', `🎉 Account created! Your store is ready at ${subdomainInput.value}.${BASE_DOMAIN}`);

//       /* Store tenant and redirect to login after success */
//       sessionStorage.setItem('oms_tenant', subdomainInput.value.trim().toLowerCase());
//       setTimeout(() => { window.location.href = 'login.html'; }, 2500);
//     }, 2200);
//   });

//   /* --- Individual validators --- */
//   function validateFullName(input) {
//     const v = input?.value.trim();
//     if (!v || !Validator.isRequired(v))    { showFieldError(input, 'Full name is required.'); return false; }
//     if (!Validator.minLength(v, 3))        { showFieldError(input, 'Name must be at least 3 characters.'); return false; }
//     clearFieldError(input);
//     return true;
//   }

//   function validateRegEmail(input) {
//     const v = input?.value.trim();
//     if (!v || !Validator.isRequired(v))    { showFieldError(input, 'Email address is required.'); return false; }
//     if (!Validator.isEmail(v))             { showFieldError(input, 'Please enter a valid email address.'); return false; }
//     clearFieldError(input);
//     return true;
//   }

//   function validatePhone(input) {
//     const v = input?.value.trim();
//     if (!v || !Validator.isRequired(v))    { showFieldError(input, 'Phone number is required.'); return false; }
//     if (!Validator.isPhone(v))             { showFieldError(input, 'Enter a valid phone number (7–15 digits).'); return false; }
//     clearFieldError(input);
//     return true;
//   }

//   function validateCompany(input) {
//     const v = input?.value.trim();
//     if (!v || !Validator.isRequired(v))    { showFieldError(input, 'Company name is required.'); return false; }
//     if (!Validator.minLength(v, 2))        { showFieldError(input, 'Company name must be at least 2 characters.'); return false; }
//     clearFieldError(input);
//     return true;
//   }

//   function validateSubdomain(input) {
//     const v = input?.value.trim().toLowerCase();
//     if (!v || !Validator.isRequired(v))    { showFieldError(input, 'Company subdomain is required.'); return false; }
//     if (!Validator.isDomainSlug(v))        { showFieldError(input, 'Use only lowercase letters, numbers, and hyphens.'); return false; }
//     if (!Validator.minLength(v, 2))        { showFieldError(input, 'Subdomain must be at least 2 characters.'); return false; }
//     clearFieldError(input);
//     return true;
//   }

//   function validateRegPassword(input) {
//     const v = input?.value;
//     if (!v || !Validator.isRequired(v))    { showFieldError(input, 'Password is required.'); return false; }
//     if (!Validator.minLength(v, 8))        { showFieldError(input, 'Password must be at least 8 characters.'); return false; }
//     if (!/[A-Z]/.test(v))                 { showFieldError(input, 'Include at least one uppercase letter.'); return false; }
//     if (!/[0-9]/.test(v))                 { showFieldError(input, 'Include at least one number.'); return false; }
//     clearFieldError(input);
//     return true;
//   }

//   function validateConfirmPass(input, passInput) {
//     const v  = input?.value;
//     const p  = passInput?.value;
//     if (!v || !Validator.isRequired(v))    { showFieldError(input, 'Please confirm your password.'); return false; }
//     if (!Validator.matches(v, p))          { showFieldError(input, 'Passwords do not match.'); return false; }
//     clearFieldError(input);
//     return true;
//   }
// }

// /* ============================================================
//    RIPPLE EFFECT ON BUTTONS
//    ============================================================ */
// function initRippleEffects() {
//   document.querySelectorAll('.btn-primary').forEach(btn => {
//     btn.addEventListener('click', function(e) {
//       if (this.classList.contains('loading')) return;

//       const rect   = this.getBoundingClientRect();
//       const x      = e.clientX - rect.left;
//       const y      = e.clientY - rect.top;
//       const ripple = document.createElement('span');

//       ripple.style.cssText = `
//         position: absolute;
//         width: 4px; height: 4px;
//         background: rgba(255,255,255,0.4);
//         border-radius: 50%;
//         transform: scale(0);
//         left: ${x}px; top: ${y}px;
//         animation: rippleAnim 0.6s linear;
//         pointer-events: none;
//       `;

//       this.appendChild(ripple);
//       setTimeout(() => ripple.remove(), 600);
//     });
//   });

//   /* Inject ripple keyframes */
//   if (!document.getElementById('ripple-style')) {
//     const style = document.createElement('style');
//     style.id = 'ripple-style';
//     style.textContent = `
//       @keyframes rippleAnim {
//         to { transform: scale(80); opacity: 0; }
//       }
//     `;
//     document.head.appendChild(style);
//   }
// }

// /* ============================================================
//    CUSTOM CHECKBOXES - INIT
//    ============================================================ */
// function initCustomCheckboxes() {
//   document.querySelectorAll('.checkbox-group').forEach(group => {
//     const box   = group.querySelector('.custom-checkbox');
//     const input = group.querySelector('input[type="checkbox"]');
//     if (!box) return;

//     group.addEventListener('click', (e) => {
//       if (e.target === input) return; /* avoid double-toggle */
//       box.classList.toggle('checked');
//       if (input) input.checked = box.classList.contains('checked');
//     });
//   });
// }

// /* ============================================================
//    FLOATING LABEL ENHANCEMENT (focus states on wrapper)
//    ============================================================ */
// function initInputAnimations() {
//   document.querySelectorAll('.form-control').forEach(input => {
//     /* Add focus glow to wrapper */
//     input.addEventListener('focus', () => {
//       input.closest('.input-wrapper')?.classList.add('focused');
//     });
//     input.addEventListener('blur', () => {
//       input.closest('.input-wrapper')?.classList.remove('focused');
//     });
//   });
// }

// /* ============================================================
//    GLOBAL INIT
//    ============================================================ */
// document.addEventListener('DOMContentLoaded', () => {
//   /* Theme */
//   ThemeManager.init();

//   /* Dark mode toggle button */
//   const toggleBtn = document.querySelector('.dark-mode-toggle');
//   if (toggleBtn) {
//     toggleBtn.addEventListener('click', () => ThemeManager.toggle());
//   }

//   /* Screen-specific logic */
//   initDomainScreen();
//   initLoginScreen();
//   initRegisterScreen();

//   /* Global UX enhancements */
//   initRippleEffects();
//   initCustomCheckboxes();
//   initInputAnimations();

//   /* Prevent default form submission flicker */
//   document.querySelectorAll('form').forEach(form => {
//     form.setAttribute('novalidate', '');
//   });
// });


document.addEventListener("DOMContentLoaded", function () {
  console.log("auth.js loaded");
});
