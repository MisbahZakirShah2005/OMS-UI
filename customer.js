/* ============================================================
   OMS Customer Dashboard — app.js
   Clean vanilla JS for interactivity
   ============================================================ */

/* ── DOM Ready ── */
document.addEventListener('DOMContentLoaded', () => {
  initTabs();
  initSearch();
  initDropdowns();
  animateNumbers();
});


/* ============================================================
   FILTER TABS
   ============================================================ */
function initTabs() {
  const tabs = document.querySelectorAll('#filterTabs .tab');
  const rows = document.querySelectorAll('#tableBody .table-row');

  tabs.forEach(tab => {
    tab.addEventListener('click', () => {
      tabs.forEach(t => t.classList.remove('active'));
      tab.classList.add('active');

      const filter = tab.dataset.filter;

      rows.forEach(row => {
        if (filter === 'all' || row.dataset.filter === filter) {
          row.classList.remove('hidden');
        } else {
          row.classList.add('hidden');
        }
      });

      // Update showing count
      const visible = document.querySelectorAll('#tableBody .table-row:not(.hidden)').length;
      showToast(`Showing ${visible} customer${visible !== 1 ? 's' : ''} in "${tab.textContent.trim().split('\n')[0].trim()}"`, 'success');
    });
  });
}


/* ============================================================
   SEARCH
   ============================================================ */
function initSearch() {
  const input = document.getElementById('searchInput');
  if (!input) return;

  input.addEventListener('input', () => {
    const val = input.value.toLowerCase().trim();
    const rows = document.querySelectorAll('#tableBody .table-row');

    rows.forEach(row => {
      const name   = row.querySelector('.cust-name')?.textContent?.toLowerCase() || '';
      const phone  = row.querySelector('.td-phone')?.textContent?.toLowerCase() || '';
      const loc    = row.querySelector('.cust-loc')?.textContent?.toLowerCase() || '';

      if (!val || name.includes(val) || phone.includes(val) || loc.includes(val)) {
        row.classList.remove('hidden');
      } else {
        row.classList.add('hidden');
      }
    });
  });

  // CMD+K focus shortcut
  document.addEventListener('keydown', (e) => {
    if ((e.metaKey || e.ctrlKey) && e.key === 'k') {
      e.preventDefault();
      input.focus();
    }
    if (e.key === 'Escape' && document.activeElement === input) {
      input.blur();
      input.value = '';
      document.querySelectorAll('#tableBody .table-row').forEach(r => r.classList.remove('hidden'));
    }
  });
}


/* ============================================================
   MORE MENU DROPDOWNS
   ============================================================ */
function initDropdowns() {
  // Close all dropdowns when clicking outside
  document.addEventListener('click', (e) => {
    if (!e.target.closest('.more-menu-wrap')) {
      document.querySelectorAll('.more-dropdown.open').forEach(d => d.classList.remove('open'));
    }
  });
}

function toggleMenu(btn) {
  const wrap    = btn.closest('.more-menu-wrap');
  const dropdown = wrap.querySelector('.more-dropdown');
  const isOpen  = dropdown.classList.contains('open');

  // Close all
  document.querySelectorAll('.more-dropdown.open').forEach(d => d.classList.remove('open'));

  if (!isOpen) dropdown.classList.add('open');
}


/* ============================================================
   SELECT ALL ROWS
   ============================================================ */
function toggleAll(masterCb) {
  const checks = document.querySelectorAll('.row-check');
  checks.forEach(cb => cb.checked = masterCb.checked);

  if (masterCb.checked) {
    document.querySelectorAll('.table-row').forEach(r => r.style.background = '#f0fdf4');
    showToast(`Selected all ${checks.length} customers`, 'success');
  } else {
    document.querySelectorAll('.table-row').forEach(r => r.style.background = '');
  }
}


/* ============================================================
   MODAL — NEW CUSTOMER
   ============================================================ */
function openModal() {
  const overlay = document.getElementById('modalOverlay');
  overlay.classList.add('open');
  document.body.style.overflow = 'hidden';
}

function closeModal() {
  const overlay = document.getElementById('modalOverlay');
  overlay.classList.remove('open');
  document.body.style.overflow = '';
}

function closeModalOutside(e) {
  if (e.target.id === 'modalOverlay') closeModal();
}


/* ============================================================
   FILTER PANEL
   ============================================================ */
function openFilterPanel() {
  document.getElementById('filterPanel').classList.add('open');
  document.getElementById('fpOverlay').classList.add('open');
  document.body.style.overflow = 'hidden';
}

function closeFilterPanel() {
  document.getElementById('filterPanel').classList.remove('open');
  document.getElementById('fpOverlay').classList.remove('open');
  document.body.style.overflow = '';
}


/* ============================================================
   RANGE SLIDER DISPLAY
   ============================================================ */
function updateRange(input, id) {
  document.getElementById(id).textContent = input.value + '%';
}


/* ============================================================
   EXPORT CSV (simulated)
   ============================================================ */
function exportCSV() {
  // Build dummy CSV content
  const headers = ['Name', 'Location', 'Phone', 'Orders', 'Total Spent', 'Status', 'Risk Score', 'Tags'];
  const rows = [];

  document.querySelectorAll('#tableBody .table-row:not(.hidden)').forEach(row => {
    const name   = row.querySelector('.cust-name')?.innerText?.replace(/\s+/g, ' ').trim() || '';
    const loc    = row.querySelector('.cust-loc')?.innerText?.replace(/\s+/g, ' ').trim() || '';
    const phone  = row.querySelector('.td-phone')?.innerText?.trim() || '';
    const orders = row.querySelector('.ord-count')?.innerText?.trim() || '';
    const spent  = row.querySelector('.spent-amt')?.innerText?.trim() || '';
    const status = row.querySelector('.badge')?.innerText?.trim() || '';
    const risk   = row.querySelector('.risk-pct')?.innerText?.trim() || '';
    const tags   = Array.from(row.querySelectorAll('.tag')).map(t => t.innerText.trim()).join(' | ');
    rows.push([name, loc, phone, orders, spent, status, risk, tags]);
  });

  const csvContent = [headers, ...rows].map(r => r.map(c => `"${c}"`).join(',')).join('\n');
  const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
  const url  = URL.createObjectURL(blob);

  const a = document.createElement('a');
  a.href = url;
  a.download = 'customers_export_' + new Date().toISOString().slice(0,10) + '.csv';
  document.body.appendChild(a);
  a.click();
  document.body.removeChild(a);
  URL.revokeObjectURL(url);

  showToast('<i class="fa-solid fa-file-csv"></i> CSV exported successfully!', 'success');
}


/* ============================================================
   BULK ACTIONS
   ============================================================ */
function applyBulk() {
  const action = document.getElementById('bulkAction').value;
  const checked = document.querySelectorAll('.row-check:checked');

  if (!action) {
    showToast('Please select a bulk action first.', 'warning');
    return;
  }
  if (checked.length === 0) {
    showToast('No customers selected.', 'warning');
    return;
  }

  const labels = {
    export:    `Exporting ${checked.length} customer(s)…`,
    tag:       `Tag added to ${checked.length} customer(s).`,
    blacklist: `${checked.length} customer(s) blacklisted.`,
    delete:    `${checked.length} customer(s) deleted.`
  };

  showToast(labels[action] || 'Action applied.', action === 'delete' ? 'error' : 'success');
  document.getElementById('bulkAction').value = '';
}


/* ============================================================
   TOAST NOTIFICATION
   ============================================================ */
function showToast(msg, type = '') {
  const toast = document.getElementById('toast');
  toast.innerHTML = msg;
  toast.className = 'toast show ' + type;

  clearTimeout(toast._timer);
  toast._timer = setTimeout(() => {
    toast.classList.remove('show');
  }, 3200);
}


/* ============================================================
   ANIMATE STAT NUMBERS (COUNT-UP)
   ============================================================ */
function animateNumbers() {
  const numbers = document.querySelectorAll('.stat-number');

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (!entry.isIntersecting) return;
      const el  = entry.target;
      const raw = el.textContent.replace(/[^0-9]/g, '');
      const target = parseInt(raw, 10);
      if (isNaN(target)) return;

      const prefix = el.textContent.match(/^[^0-9]*/)?.[0] || '';
      const suffix = el.textContent.match(/[^0-9]*$/)?.[0] || '';
      const duration = 1200;
      const step = Math.max(1, Math.floor(target / (duration / 16)));
      let current = 0;

      const timer = setInterval(() => {
        current += step;
        if (current >= target) {
          current = target;
          clearInterval(timer);
        }
        el.textContent = prefix + current.toLocaleString() + suffix;
      }, 16);

      observer.unobserve(el);
    });
  }, { threshold: 0.1 });

  numbers.forEach(el => observer.observe(el));
}


/* ============================================================
   ROW CLICK HIGHLIGHT
   ============================================================ */
document.addEventListener('click', (e) => {
  const row = e.target.closest('.table-row');
  if (!row) return;

  // Don't trigger on action buttons or checkboxes
  if (e.target.closest('.td-actions-cell') || e.target.type === 'checkbox') return;

  // Brief highlight pulse
  row.style.transition = 'background 0.15s ease';
  row.style.background = '#f0fdf4';
  setTimeout(() => { row.style.background = ''; }, 800);
});


/* ============================================================
   PAGE BUTTONS (visual only)
   ============================================================ */
document.querySelectorAll('.page-btn').forEach(btn => {
  btn.addEventListener('click', function() {
    if (this.disabled || this.querySelector('.fa-chevron-left') || this.querySelector('.fa-chevron-right')) return;
    document.querySelectorAll('.page-btn').forEach(b => b.classList.remove('active'));
    this.classList.add('active');
    showToast(`Page ${this.textContent} loaded`, 'success');
  });
});


/* ============================================================
   KEYBOARD SHORTCUTS INFO
   ============================================================ */
document.addEventListener('keydown', (e) => {
  // N = New Customer
  if (e.key === 'n' && !e.ctrlKey && !e.metaKey && document.activeElement.tagName !== 'INPUT' && document.activeElement.tagName !== 'TEXTAREA') {
    openModal();
  }
  // ESC = Close modal / filter panel
  if (e.key === 'Escape') {
    closeModal();
    closeFilterPanel();
  }
});
