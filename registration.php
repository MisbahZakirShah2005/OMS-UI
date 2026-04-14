<?php
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/includes/functions.php';

$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <?php include 'partials/head.php'; ?>
</head>
<body>

  <div class="auth-container">

    <div class="auth-left" role="complementary" aria-label="Brand information">

      <div class="orb orb-1" aria-hidden="true"></div>
      <div class="orb orb-2" aria-hidden="true"></div>
      <div class="orb orb-3" aria-hidden="true"></div>

      <div class="brand-logo">
        <div class="brand-logo-icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 14H9V8h2v8zm4 0h-2V8h2v8z"/>
          </svg>
        </div>
        <span class="brand-logo-text">OMS <span>Platform</span></span>
      </div>

      <div class="brand-content">
        <div class="brand-badge">Free 14-Day Trial</div>
        <p class="brand-heading">Business Solution</p>
        <h1 class="brand-tagline">
          Start your<br/>
          journey with<br/>
          <span>OMS today.</span>
        </h1>
      </div>

    </div>

    <div class="auth-right" role="main">

      <button
        class="dark-mode-toggle"
        aria-label="Switch to dark mode"
        title="Toggle Dark Mode"
        type="button"
      >🌙</button>

      <div class="form-card">

        <div class="form-header">
          <h2 class="form-title">Register Your Company</h2>
          <p class="form-subtitle">
            Let's create your company account and get started with OMS.
          </p>
        </div>

        <?php if ($flash): ?>
          <div class="alert <?php echo $flash['type'] === 'success' ? 'alert-success visible' : 'alert-error visible'; ?>" role="alert">
            <?php echo $flash['message']; ?>
          </div>
        <?php else: ?>
          <div class="alert" role="alert" aria-live="assertive"></div>
        <?php endif; ?>

        <form 
          id="registerForm" 
          method="POST" 
          action="<?= BASE_URL ?>/modules/auth/register-handler.php" 
          novalidate 
          aria-label="Company registration form"
        >

          <p class="form-section-heading">👤 Personal Information</p>

          <div class="form-group">
            <label class="form-label" for="fullName">Full Name <span class="required">*</span></label>
            <div class="input-wrapper">
              <span class="input-icon">🧑</span>
              <input
                type="text"
                id="fullName"
                name="fullName"
                class="form-control has-left-icon"
                placeholder="e.g. John Smith"
                value="<?php echo htmlspecialchars(old('fullName')); ?>"
              />
            </div>
          </div>

          <div class="form-grid-2">
            <div class="form-group">
              <label class="form-label" for="regEmail">Email <span class="required">*</span></label>
              <div class="input-wrapper">
                <span class="input-icon">✉️</span>
                <input
                  type="email"
                  id="regEmail"
                  name="email"
                  class="form-control has-left-icon"
                  placeholder="you@company.com"
                  value="<?php echo htmlspecialchars(old('email')); ?>"
                />
              </div>
            </div>

            <div class="form-group">
              <label class="form-label" for="phone">Phone <span class="required">*</span></label>
              <div class="phone-input-group" id="phoneInputGroup">
                <div class="phone-prefix">🇵🇰 +92</div>
                <input
                  type="tel"
                  id="phone"
                  name="phone"
                  class="form-control"
                  placeholder="3001234567"
                  value="<?php echo htmlspecialchars(old('phone')); ?>"
                />
              </div>
            </div>
          </div>

          <p class="form-section-heading">🏢 Company Information</p>

          <div class="form-group">
            <label class="form-label" for="companyName">Company Name <span class="required">*</span></label>
            <div class="input-wrapper">
              <span class="input-icon">🏢</span>
              <input
                type="text"
                id="companyName"
                name="companyName"
                class="form-control has-left-icon"
                placeholder="e.g. TechRetail Inc."
                value="<?php echo htmlspecialchars(old('companyName')); ?>"
              />
            </div>
          </div>

          <div class="form-group">
            <label class="form-label" for="companySubdomain">Company Subdomain <span class="required">*</span></label>
            <div class="input-wrapper">
              <span class="input-icon">🌐</span>
              <input
                type="text"
                id="companySubdomain"
                name="companySubdomain"
                class="form-control has-left-icon"
                placeholder="e.g. techretail"
                value="<?php echo htmlspecialchars(old('companySubdomain')); ?>"
              />
            </div>

            <div class="domain-preview">
              <span class="domain-preview-icon">🔗</span>
              <span class="domain-preview-text">
                Your store URL:
                <strong id="subdomainPreviewText">
                  <?php echo old('companySubdomain') ? htmlspecialchars(old('companySubdomain')) : 'companyname'; ?>
                </strong>.deeptalkintuitivereadings.com
              </span>
            </div>
          </div>

          <p class="form-section-heading">🔒 Account Security</p>

          <div class="form-group">
            <label class="form-label" for="regPassword">Password <span class="required">*</span></label>
            <div class="input-wrapper">
              <span class="input-icon">🔑</span>
              <input
                type="password"
                id="regPassword"
                name="password"
                class="form-control has-left-icon has-right-icon"
                placeholder="Min 8 chars, 1 uppercase, 1 number"
              />
            </div>
          </div>

          <div class="form-group">
            <label class="form-label" for="confirmPassword">Confirm Password <span class="required">*</span></label>
            <div class="input-wrapper">
              <span class="input-icon">🔒</span>
              <input
                type="password"
                id="confirmPassword"
                name="confirmPassword"
                class="form-control has-left-icon has-right-icon"
                placeholder="Re-enter your password"
              />
            </div>
          </div>

          <div class="terms-group">
            <label class="checkbox-group">
              <input type="checkbox" id="termsInput" name="terms" value="1" />
              <div class="custom-checkbox" id="termsCheckbox"></div>
            </label>
            <p class="terms-text" id="termsLabel">
              I agree to the
              <a href="#" onclick="return false;">Terms of Service</a>
              and
              <a href="#" onclick="return false;">Privacy Policy</a>.
            </p>
          </div>

          <button type="submit" id="registerSubmitBtn" class="btn btn-primary">
            <span class="btn-text">🚀 Create Account — It's Free</span>
          </button>

        </form>

        <div class="form-footer">
          Already have an account?
          <a href="<?= BASE_URL ?>/login.php">Sign In →</a>
        </div>

      </div>
    </div>
  </div>

  <script src="<?= BASE_URL ?>/assets/js/auth.js"></script>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const subdomainInput = document.getElementById('companySubdomain');
      const previewText = document.getElementById('subdomainPreviewText');
      const termsBox = document.getElementById('termsCheckbox');
      const termsInput = document.getElementById('termsInput');

      if (subdomainInput && previewText) {
        const updatePreview = () => {
          let value = subdomainInput.value.toLowerCase().replace(/[^a-z0-9\-]/g, '').trim();
          previewText.textContent = value || 'companyname';
        };

        subdomainInput.addEventListener('input', updatePreview);
        updatePreview();
      }

      if (termsBox && termsInput) {
        termsBox.addEventListener('click', () => {
          termsInput.checked = !termsInput.checked;
          termsBox.classList.toggle('checked', termsInput.checked);
        });

        termsInput.addEventListener('change', () => {
          termsBox.classList.toggle('checked', termsInput.checked);
        });
      }
    });
  </script>

</body>
</html>