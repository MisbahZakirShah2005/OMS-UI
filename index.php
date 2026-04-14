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
        <div class="brand-badge" aria-label="Platform status">Multi-Tenant SaaS</div>
        <p class="brand-heading">Business Solution</p>
        <h1 class="brand-tagline">
          Unleash your<br/>
          <span class="highlight">solution today.</span>
        </h1>
        <p class="brand-description">
          Your all-in-one Order Management System. From inventory to delivery, manage every order with precision and speed.
        </p>

        <ul class="brand-features" aria-label="Platform features">
          <li>
            <span class="feature-icon" aria-hidden="true">📦</span>
            Smart order tracking & management
          </li>
          <li>
            <span class="feature-icon" aria-hidden="true">🔒</span>
            Enterprise-grade security & compliance
          </li>
          <li>
            <span class="feature-icon" aria-hidden="true">📊</span>
            Real-time analytics & reporting
          </li>
          <li>
            <span class="feature-icon" aria-hidden="true">🌐</span>
            Multi-store, multi-tenant architecture
          </li>
        </ul>
      </div>

      <div class="brand-stats" role="region" aria-label="Platform statistics">
        <div class="stat-card">
          <div class="stat-number">12K+</div>
          <div class="stat-label">Active Stores</div>
        </div>
        <div class="stat-card">
          <div class="stat-number">99.9%</div>
          <div class="stat-label">Uptime SLA</div>
        </div>
        <div class="stat-card">
          <div class="stat-number">4.9★</div>
          <div class="stat-label">User Rating</div>
        </div>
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
          <div class="form-step-indicator" aria-label="Step 1 of 3" role="progressbar" aria-valuenow="1" aria-valuemin="1" aria-valuemax="3">
            <div class="step-dot active"></div>
            <div class="step-dot"></div>
            <div class="step-dot"></div>
          </div>
          <p class="step-label">Step 1 of 3 — Store Lookup</p>

          <h2 class="form-title">Find Your Store</h2>
          <p class="form-subtitle">
            Enter your store domain to proceed to your account. Don't have one?
            <a href="<?= BASE_URL ?>/registration.php" class="form-link">Create a new store</a>.
          </p>
        </div>

        <?php if ($flash): ?>
          <div class="alert <?= $flash['type'] === 'success' ? 'alert-success visible' : 'alert-error visible'; ?>" role="alert" aria-live="assertive">
            <?= $flash['message']; ?>
          </div>
        <?php else: ?>
          <div class="alert" role="alert" aria-live="assertive" style="display:none;"></div>
        <?php endif; ?>

        <div class="info-card" role="note">
          <span class="info-card-icon">💡</span>
          <div class="info-card-text">
            Your store domain is the unique identifier your company registered with.
            <strong>Example: mycompany</strong> (without the full URL).
          </div>
        </div>

        <form 
          id="domainForm"
          method="POST"
          action="<?= BASE_URL ?>/modules/company/domain-check.php"
          novalidate
          aria-label="Store domain lookup form"
        >

          <div class="form-group">
            <label class="form-label" for="domainName">
              Domain Name <span class="required" aria-label="required">*</span>
            </label>

            <div class="input-wrapper">
              <span class="input-icon" aria-hidden="true" style="z-index:2;">🏪</span>

              <div class="domain-input-group" id="domainInputGroup" style="flex:1;">
                <input
                  type="text"
                  id="domainName"
                  name="domainName"
                  class="form-control has-left-icon"
                  placeholder="e.g. mystore"
                  autocomplete="off"
                  autocapitalize="none"
                  spellcheck="false"
                  maxlength="63"
                  aria-required="true"
                  aria-describedby="domainNameError domainPreview"
                />
                <span class="domain-suffix" aria-hidden="true">.deeptalkintuitivereadings.com</span>
              </div>
            </div>

            <div class="field-error" id="domainNameError" role="alert" aria-live="polite"></div>

            <div class="domain-preview" id="domainPreview" aria-label="Domain preview" role="status" aria-live="polite">
              <span class="domain-preview-icon" aria-hidden="true">🔗</span>
              <span class="domain-preview-text">
                Your store: <strong id="domainPreviewText">yourstore</strong>.deeptalkintuitivereadings.com
              </span>
            </div>
          </div>

          <button
            type="submit"
            id="domainSubmitBtn"
            class="btn btn-primary"
            aria-label="Proceed to store login"
          >
            <span class="btn-text">Proceed to Store →</span>
            <span class="btn-spinner" aria-hidden="true"></span>
          </button>

        </form>

        <div class="form-footer">
          New to OMS?
          <a href="<?= BASE_URL ?>/registration.php" aria-label="Register a new store">
            Create your store
          </a>
          &nbsp;—&nbsp;it's free to start.
        </div>

        <div class="trust-badges" role="list" aria-label="Security certifications">
          <div class="trust-badge" role="listitem">
            <span class="trust-badge-icon">🔒</span>
            SSL Secured
          </div>
          <div class="trust-badge" role="listitem">
            <span class="trust-badge-icon">🛡️</span>
            GDPR Ready
          </div>
          <div class="trust-badge" role="listitem">
            <span class="trust-badge-icon">✅</span>
            SOC 2 Type II
          </div>
        </div>

      </div>
    </div>

  </div>

  <script src="<?= BASE_URL ?>/assets/js/auth.js"></script>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const input = document.getElementById('domainName');
      const group = document.getElementById('domainInputGroup');
      const previewText = document.getElementById('domainPreviewText');

      if (input && previewText) {
        const updatePreview = () => {
          const value = input.value.trim().toLowerCase();
          previewText.textContent = value !== '' ? value : 'yourstore';
        };

        input.addEventListener('input', updatePreview);
        updatePreview();
      }

      if (input && group) {
        const observer = new MutationObserver(() => {
          if (input.classList.contains('error')) {
            group.classList.add('error');
            group.classList.remove('success');
          } else if (input.classList.contains('success')) {
            group.classList.remove('error');
            group.classList.add('success');
          } else {
            group.classList.remove('error', 'success');
          }
        });

        observer.observe(input, { attributes: true, attributeFilter: ['class'] });
      }
    });
  </script>

</body>
</html>