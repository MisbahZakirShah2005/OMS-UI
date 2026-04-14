<!DOCTYPE html>
<html lang="en">
<head>
     <?php include 'partials/head.php'; ?>
  <meta charset="UTF-8" />

  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>OMS Admin — Reports</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>
<link rel="stylesheet" href="assets/css/report.css">
</head>
<body>

  <!-- ═══════════════════════════════════════════
       APP WRAPPER
  ═══════════════════════════════════════════ -->
  <div class="app-wrapper">

    <!-- ═══════════════════════════════════════════
         SIDEBAR
    ═══════════════════════════════════════════ -->
    <aside class="sidebar" id="sidebar">

      <!-- Sidebar overlay for mobile -->
      <div class="sidebar-overlay" id="sidebarOverlay"></div>
<?php include 'partials/sidebar.php'; ?>
    </aside>

    <!-- ═══════════════════════════════════════════
         MAIN CONTENT
    ═══════════════════════════════════════════ -->
    <main class="main-content" id="mainContent">

      <!-- TOP HEADER -->
      <header class="top-header">
        <main class="main">
      <header class="topbar">
       
          <?php include 'partials/topbar.php'; ?>
    
      </header>
    </main>
      </header>

      <!-- PAGE BODY -->
      <div class="page-body">

        <!-- PAGE HERO -->
        <section class="page-hero">
          <div class="hero-text">
            <h1 class="hero-title">Reports</h1>
            <p class="hero-subtitle">Generate and analyze various reports to gain insights into your operations.</p>
          </div>
          <div class="hero-actions">
            <button class="btn btn-ghost" id="exportBtn">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
              Export
            </button>
            <button class="btn btn-secondary" id="scheduleBtn">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
              Schedule Report
            </button>
            <button class="btn btn-primary" id="createReportBtn">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
              Create Report
            </button>
          </div>
        </section>

        <!-- STATS CARDS -->
        <section class="stats-grid" aria-label="Summary statistics">

          <article class="stat-card accent-blue">
            <div class="stat-card-inner">
              <div class="stat-top">
                <div class="stat-icon-wrap blue">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg>
                </div>
                <span class="stat-badge growth">
                  <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="18 15 12 9 6 15"/></svg>
                  +7.8%
                </span>
              </div>
              <div class="stat-value">1,245</div>
              <div class="stat-label">Sales Reports</div>
              <div class="stat-sublabel">Transactions</div>
            </div>
          </article>

          <article class="stat-card accent-purple">
            <div class="stat-card-inner">
              <div class="stat-top">
                <div class="stat-icon-wrap purple">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M20.59 13.41l-7.17 7.17a2 2 0 01-2.83 0L2 12V2h10l8.59 8.59a2 2 0 010 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
                </div>
                <span class="stat-badge growth">
                  <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="18 15 12 9 6 15"/></svg>
                  +5.2%
                </span>
              </div>
              <div class="stat-value">8</div>
              <div class="stat-label">Inventory Reports</div>
              <div class="stat-sublabel">Stock Reports</div>
            </div>
          </article>

          <article class="stat-card accent-orange">
            <div class="stat-card-inner">
              <div class="stat-top">
                <div class="stat-icon-wrap orange">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="2"/><line x1="9" y1="12" x2="15" y2="12"/><line x1="9" y1="16" x2="13" y2="16"/></svg>
                </div>
                <span class="stat-badge growth">
                  <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="18 15 12 9 6 15"/></svg>
                  +6.1%
                </span>
              </div>
              <div class="stat-value">562</div>
              <div class="stat-label">Order Reports</div>
              <div class="stat-sublabel">Orders Analyzed</div>
            </div>
          </article>

          <article class="stat-card accent-teal">
            <div class="stat-card-inner">
              <div class="stat-top">
                <div class="stat-icon-wrap teal">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                </div>
                <span class="stat-badge growth">
                  <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="18 15 12 9 6 15"/></svg>
                  +2.3%
                </span>
              </div>
              <div class="stat-value">95%</div>
              <div class="stat-label">Performance Metrics</div>
              <div class="stat-sublabel">Fulfillment Rate</div>
            </div>
          </article>

        </section>

        <!-- MAIN TWO-COLUMN LAYOUT -->
        <section class="content-grid">

          <!-- LEFT: Recent Reports -->
          <div class="card recent-reports-card">
            <div class="card-header">
              <div class="card-title-group">
                <h2 class="card-title">Recent Reports</h2>
                <span class="card-subtitle">Latest generated reports</span>
              </div>
              <button class="icon-btn" aria-label="More options">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="5" r="1"/><circle cx="12" cy="12" r="1"/><circle cx="12" cy="19" r="1"/></svg>
              </button>
            </div>

            <ul class="report-list" id="reportList">

              <li class="report-item" data-id="1">
                <div class="report-item-icon blue">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg>
                </div>
                <div class="report-item-info">
                  <span class="report-name">Monthly Sales Summary</span>
                  <span class="report-meta">Sales Report &bull; PDF</span>
                </div>
                <div class="report-item-right">
                  <span class="report-date">Today</span>
                  <div class="report-actions">
                    <button class="icon-btn-sm" title="Download" aria-label="Download report">
                      <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                    </button>
                    <button class="icon-btn-sm" title="View" aria-label="View report">
                      <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                  </div>
                </div>
              </li>

              <li class="report-item" data-id="2">
                <div class="report-item-icon purple">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M20.59 13.41l-7.17 7.17a2 2 0 01-2.83 0L2 12V2h10l8.59 8.59a2 2 0 010 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
                </div>
                <div class="report-item-info">
                  <span class="report-name">Inventory Valuation Report</span>
                  <span class="report-meta">Inventory Report &bull; Excel</span>
                </div>
                <div class="report-item-right">
                  <span class="report-date">Yesterday</span>
                  <div class="report-actions">
                    <button class="icon-btn-sm" title="Download" aria-label="Download report">
                      <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                    </button>
                    <button class="icon-btn-sm" title="View" aria-label="View report">
                      <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                  </div>
                </div>
              </li>

              <li class="report-item" data-id="3">
                <div class="report-item-icon orange">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="2"/><line x1="9" y1="12" x2="15" y2="12"/><line x1="9" y1="16" x2="13" y2="16"/></svg>
                </div>
                <div class="report-item-info">
                  <span class="report-name">Order Fulfillment Analysis</span>
                  <span class="report-meta">Order Report &bull; CSV</span>
                </div>
                <div class="report-item-right">
                  <span class="report-date">Jun 15, 2025</span>
                  <div class="report-actions">
                    <button class="icon-btn-sm" title="Download" aria-label="Download report">
                      <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                    </button>
                    <button class="icon-btn-sm" title="View" aria-label="View report">
                      <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                  </div>
                </div>
              </li>

              <li class="report-item" data-id="4">
                <div class="report-item-icon teal">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                </div>
                <div class="report-item-info">
                  <span class="report-name">Stock Level Audit</span>
                  <span class="report-meta">Inventory Report &bull; PDF</span>
                </div>
                <div class="report-item-right">
                  <span class="report-date">Jun 12, 2025</span>
                  <div class="report-actions">
                    <button class="icon-btn-sm" title="Download" aria-label="Download report">
                      <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                    </button>
                    <button class="icon-btn-sm" title="View" aria-label="View report">
                      <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                  </div>
                </div>
              </li>

            </ul>

            <div class="card-footer">
              <button class="btn-outline-full" id="viewAllBtn">
                View All Reports
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
              </button>
            </div>
          </div>

          <!-- RIGHT: Charts & Analytics -->
          <div class="card charts-card">
            <div class="card-header">
              <div class="card-title-group">
                <h2 class="card-title">Report Charts & Analytics</h2>
                <span class="card-subtitle">Visual overview of key metrics</span>
              </div>
              <div class="chart-tabs">
                <button class="chart-tab active" data-tab="monthly">Monthly</button>
                <button class="chart-tab" data-tab="weekly">Weekly</button>
                <button class="chart-tab" data-tab="daily">Daily</button>
              </div>
            </div>

            <!-- Sales Overview Chart -->
            <div class="chart-section">
              <div class="chart-section-header">
                <div class="chart-legend">
                  <span class="legend-dot blue"></span>
                  <span class="legend-label">Sales Overview</span>
                </div>
                <div class="chart-kpi">
                  <span class="kpi-value">$124,500</span>
                  <span class="kpi-badge growth">
                    <svg width="9" height="9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="18 15 12 9 6 15"/></svg>
                    +7.8%
                  </span>
                </div>
              </div>
              <div class="chart-container">
                <canvas id="salesChart" aria-label="Sales Overview Chart" role="img"></canvas>
              </div>
            </div>

            <div class="chart-divider"></div>

            <!-- Order Trends Chart -->
            <div class="chart-section">
              <div class="chart-section-header">
                <div class="chart-legend">
                  <span class="legend-dot purple"></span>
                  <span class="legend-label">Order Trends</span>
                </div>
                <div class="chart-kpi">
                  <span class="kpi-value">562 Orders</span>
                  <span class="kpi-badge growth">
                    <svg width="9" height="9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="18 15 12 9 6 15"/></svg>
                    +6.1%
                  </span>
                </div>
              </div>
              <div class="chart-container chart-container--sm">
                <canvas id="ordersChart" aria-label="Order Trends Chart" role="img"></canvas>
              </div>
            </div>
          </div>

        </section>

      </div><!-- /page-body -->
    </main><!-- /main-content -->
  </div><!-- /app-wrapper -->


  <!-- ═══════════════════════════════════════════
       CREATE REPORT MODAL
  ═══════════════════════════════════════════ -->
  <div class="modal-overlay" id="modalOverlay" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
    <div class="modal" id="modal">
      <div class="modal-header">
        <div class="modal-title-group">
          <div class="modal-icon">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
          </div>
          <h2 class="modal-title" id="modalTitle">Create New Report</h2>
        </div>
        <button class="modal-close" id="modalClose" aria-label="Close modal">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
      </div>

      <div class="modal-body">
        <form id="createReportForm" novalidate>

          <div class="form-row">
            <!-- Report Name -->
            <div class="form-group">
              <label class="form-label" for="reportName">
                Report Name <span class="required">*</span>
              </label>
              <input type="text" id="reportName" name="reportName" class="form-input" placeholder="e.g. Monthly Sales Summary" autocomplete="off" />
              <span class="form-error" id="reportNameError">Report name is required.</span>
            </div>

            <!-- Report Type -->
            <div class="form-group">
              <label class="form-label" for="reportType">
                Report Type <span class="required">*</span>
              </label>
              <div class="select-wrapper">
                <select id="reportType" name="reportType" class="form-input form-select">
                  <option value="">Select report type...</option>
                  <option value="sales">Sales Report</option>
                  <option value="inventory">Inventory Report</option>
                  <option value="order">Order Report</option>
                  <option value="performance">Performance Report</option>
                </select>
                <span class="select-arrow">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
                </span>
              </div>
              <span class="form-error" id="reportTypeError">Please select a report type.</span>
            </div>
          </div>

          <div class="form-row">
            <!-- Start Date -->
            <div class="form-group">
              <label class="form-label" for="startDate">
                Start Date <span class="required">*</span>
              </label>
              <input type="date" id="startDate" name="startDate" class="form-input" />
              <span class="form-error" id="startDateError">Start date is required.</span>
            </div>

            <!-- End Date -->
            <div class="form-group">
              <label class="form-label" for="endDate">
                End Date <span class="required">*</span>
              </label>
              <input type="date" id="endDate" name="endDate" class="form-input" />
              <span class="form-error" id="endDateError">End date is required.</span>
            </div>
          </div>

          <div class="form-row">
            <!-- Warehouse -->
            <div class="form-group">
              <label class="form-label" for="warehouse">Warehouse</label>
              <div class="select-wrapper">
                <select id="warehouse" name="warehouse" class="form-input form-select">
                  <option value="">All Warehouses</option>
                  <option value="wh1">Warehouse A — New York</option>
                  <option value="wh2">Warehouse B — Los Angeles</option>
                  <option value="wh3">Warehouse C — Chicago</option>
                  <option value="wh4">Warehouse D — Houston</option>
                </select>
                <span class="select-arrow">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
                </span>
              </div>
            </div>

            <!-- Format -->
            <div class="form-group">
              <label class="form-label">
                Format <span class="required">*</span>
              </label>
              <div class="radio-group">
                <label class="radio-label">
                  <input type="radio" name="format" value="pdf" class="radio-input" checked />
                  <span class="radio-custom"></span>
                  <span class="radio-text">PDF</span>
                </label>
                <label class="radio-label">
                  <input type="radio" name="format" value="excel" class="radio-input" />
                  <span class="radio-custom"></span>
                  <span class="radio-text">Excel</span>
                </label>
                <label class="radio-label">
                  <input type="radio" name="format" value="csv" class="radio-input" />
                  <span class="radio-custom"></span>
                  <span class="radio-text">CSV</span>
                </label>
              </div>
            </div>
          </div>

          <!-- Include Charts -->
          <div class="form-group">
            <div class="checkbox-wrapper">
              <label class="checkbox-label">
                <input type="checkbox" id="includeCharts" name="includeCharts" class="checkbox-input" checked />
                <span class="checkbox-custom">
                  <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg>
                </span>
                <span class="checkbox-text">Include Charts & Visualizations</span>
              </label>
            </div>
          </div>

          <!-- Description -->
          <div class="form-group">
            <label class="form-label" for="description">Description</label>
            <textarea id="description" name="description" class="form-input form-textarea" placeholder="Optional description or notes for this report..." rows="3"></textarea>
          </div>

        </form>
      </div>

      <div class="modal-footer">
        <button class="btn btn-ghost" id="modalCancelBtn">Cancel</button>
        <button class="btn btn-primary" id="generateReportBtn">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
          Generate Report
        </button>
      </div>
    </div>
  </div><!-- /modal-overlay -->


  <!-- ═══════════════════════════════════════════
       TOAST NOTIFICATION
  ═══════════════════════════════════════════ -->
  <div class="toast" id="toast" role="alert" aria-live="polite">
    <div class="toast-icon">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg>
    </div>
    <div class="toast-content">
      <span class="toast-title" id="toastTitle">Report created successfully</span>
      <span class="toast-sub" id="toastSub">Your report is being generated.</span>
    </div>
    <button class="toast-close" id="toastClose" aria-label="Dismiss">
      <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
    </button>
  </div>


  <!-- ═══════════════════════════════════════════
       JAVASCRIPT
  ═══════════════════════════════════════════ -->
  <script>
    /**
     * OMS Admin — Reports Page
     * Vanilla JavaScript Controller
     * Version: 1.0.0
     */

    'use strict';

    /* ═══════════════════════════════════════════════════════════
       DOM CACHE — Query all needed elements once at init
    ═══════════════════════════════════════════════════════════ */
    const DOM = {
      // Sidebar
      sidebar:          document.getElementById('sidebar'),
      sidebarOverlay:   document.getElementById('sidebarOverlay'),
      hamburgerBtn:     document.getElementById('hamburgerBtn'),

      // Modal
      modalOverlay:       document.getElementById('modalOverlay'),
      modal:              document.getElementById('modal'),
      modalClose:         document.getElementById('modalClose'),
      modalCancelBtn:     document.getElementById('modalCancelBtn'),
      createReportBtn:    document.getElementById('createReportBtn'),
      generateReportBtn:  document.getElementById('generateReportBtn'),

      // Form fields
      form:         document.getElementById('createReportForm'),
      reportName:   document.getElementById('reportName'),
      reportType:   document.getElementById('reportType'),
      startDate:    document.getElementById('startDate'),
      endDate:      document.getElementById('endDate'),

      // Form errors
      reportNameError: document.getElementById('reportNameError'),
      reportTypeError: document.getElementById('reportTypeError'),
      startDateError:  document.getElementById('startDateError'),
      endDateError:    document.getElementById('endDateError'),

      // Toast
      toast:      document.getElementById('toast'),
      toastClose: document.getElementById('toastClose'),
      toastTitle: document.getElementById('toastTitle'),
      toastSub:   document.getElementById('toastSub'),

      // Charts
      salesChart:  document.getElementById('salesChart'),
      ordersChart: document.getElementById('ordersChart'),

      // UI
      viewAllBtn:  document.getElementById('viewAllBtn'),
      exportBtn:   document.getElementById('exportBtn'),
      scheduleBtn: document.getElementById('scheduleBtn'),
      logoutBtn:   document.getElementById('logoutBtn'),
      chartTabs:   document.querySelectorAll('.chart-tab'),
    };


    /* ═══════════════════════════════════════════════════════════
       STATE
    ═══════════════════════════════════════════════════════════ */
    const State = {
      isSidebarOpen: false,
      isModalOpen:   false,
      toastTimer:    null,
      activeTab:     'monthly',
      charts:        {},
    };


    /* ═══════════════════════════════════════════════════════════
       CHART DATA SETS
    ═══════════════════════════════════════════════════════════ */
    const ChartData = {
      sales: {
        monthly: {
          labels: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
          values: [38000,42000,35000,51000,47000,62000,55000,70000,64000,72000,68000,80000],
        },
        weekly: {
          labels: ['W1','W2','W3','W4','W5','W6','W7','W8'],
          values: [9200,11800,10300,13500,12100,15800,14200,17600],
        },
        daily: {
          labels: ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'],
          values: [3100,4500,3900,5200,4800,6100,5500],
        },
      },
      orders: {
        monthly: {
          labels: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
          values: [42,55,48,68,63,82,75,91,86,97,88,112],
        },
        weekly: {
          labels: ['W1','W2','W3','W4','W5','W6','W7','W8'],
          values: [18,24,21,31,27,38,34,44],
        },
        daily: {
          labels: ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'],
          values: [8,13,11,17,14,20,18],
        },
      },
    };


    /* ═══════════════════════════════════════════════════════════
       SIDEBAR MODULE
    ═══════════════════════════════════════════════════════════ */
    const Sidebar = (() => {

      function open() {
        State.isSidebarOpen = true;
        DOM.sidebar.classList.add('is-open');
        DOM.sidebarOverlay.classList.add('is-visible');
        DOM.hamburgerBtn.classList.add('is-open');
        DOM.hamburgerBtn.setAttribute('aria-expanded', 'true');
        document.body.style.overflow = 'hidden';
      }

      function close() {
        State.isSidebarOpen = false;
        DOM.sidebar.classList.remove('is-open');
        DOM.sidebarOverlay.classList.remove('is-visible');
        DOM.hamburgerBtn.classList.remove('is-open');
        DOM.hamburgerBtn.setAttribute('aria-expanded', 'false');
        document.body.style.overflow = '';
      }

      function toggle() {
        State.isSidebarOpen ? close() : open();
      }

      function init() {
        DOM.hamburgerBtn.addEventListener('click', toggle);
        DOM.sidebarOverlay.addEventListener('click', close);

        const navItems = DOM.sidebar.querySelectorAll('.nav-item');
        navItems.forEach(item => {
          item.addEventListener('click', () => {
            if (window.innerWidth <= 1024) close();
          });
        });

        window.addEventListener('resize', () => {
          if (window.innerWidth > 1024 && State.isSidebarOpen) close();
        });
      }

      return { init, open, close, toggle };
    })();


    /* ═══════════════════════════════════════════════════════════
       MODAL MODULE
    ═══════════════════════════════════════════════════════════ */
    const Modal = (() => {

      function open() {
        State.isModalOpen = true;
        DOM.modalOverlay.classList.add('is-open');
        DOM.modalOverlay.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
        requestAnimationFrame(() => { DOM.reportName.focus(); });
      }

      function close() {
        State.isModalOpen = false;
        DOM.modalOverlay.classList.remove('is-open');
        DOM.modalOverlay.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
        clearErrors();
      }

      function handleOverlayClick(e) {
        if (e.target === DOM.modalOverlay) close();
      }

      function handleKeydown(e) {
        if (e.key === 'Escape' && State.isModalOpen) close();
      }

      function init() {
        DOM.createReportBtn.addEventListener('click', open);
        DOM.modalClose.addEventListener('click', close);
        DOM.modalCancelBtn.addEventListener('click', close);
        DOM.modalOverlay.addEventListener('click', handleOverlayClick);
        document.addEventListener('keydown', handleKeydown);

        const today = new Date();
        const firstOfMonth = new Date(today.getFullYear(), today.getMonth(), 1);
        DOM.endDate.value   = formatDateInput(today);
        DOM.startDate.value = formatDateInput(firstOfMonth);

        [DOM.reportName, DOM.reportType, DOM.startDate, DOM.endDate].forEach(field => {
          field.addEventListener('input',  () => clearFieldError(field));
          field.addEventListener('change', () => clearFieldError(field));
        });
      }

      return { init, open, close };
    })();


    /* ═══════════════════════════════════════════════════════════
       FORM VALIDATION MODULE
    ═══════════════════════════════════════════════════════════ */
    const FormValidator = (() => {

      const rules = [
        {
          field:    DOM.reportName,
          error:    DOM.reportNameError,
          validate: (v) => v.trim().length >= 2,
          message:  'Report name must be at least 2 characters.',
        },
        {
          field:    DOM.reportType,
          error:    DOM.reportTypeError,
          validate: (v) => v !== '',
          message:  'Please select a report type.',
        },
        {
          field:    DOM.startDate,
          error:    DOM.startDateError,
          validate: (v) => v !== '',
          message:  'Start date is required.',
        },
        {
          field:    DOM.endDate,
          error:    DOM.endDateError,
          validate: (v, fd) => {
            if (v === '') return false;
            return new Date(v) >= new Date(fd.startDate);
          },
          message:  'End date must be after start date.',
        },
      ];

      function validate() {
        let isValid = true;
        const formData = { startDate: DOM.startDate.value, endDate: DOM.endDate.value };

        rules.forEach(rule => {
          const passed = rule.validate(rule.field.value, formData);
          if (!passed) {
            showFieldError(rule.field, rule.error, rule.message);
            isValid = false;
          } else {
            clearFieldError(rule.field, rule.error);
          }
        });

        return isValid;
      }

      return { validate };
    })();


    /* ═══════════════════════════════════════════════════════════
       FIELD ERROR HELPERS
    ═══════════════════════════════════════════════════════════ */
    function showFieldError(field, errorEl, message) {
      field.classList.add('has-error');
      if (errorEl) {
        errorEl.textContent = message;
        errorEl.classList.add('is-visible');
      }
    }

    function clearFieldError(field, errorEl) {
      if (!field) return;
      field.classList.remove('has-error');
      const el = errorEl
        || field.parentElement.querySelector('.form-error')
        || field.closest('.form-group')?.querySelector('.form-error');
      if (el) el.classList.remove('is-visible');
    }

    function clearErrors() {
      DOM.form.querySelectorAll('.form-error').forEach(el => el.classList.remove('is-visible'));
      DOM.form.querySelectorAll('.has-error').forEach(el => el.classList.remove('has-error'));
    }


    /* ═══════════════════════════════════════════════════════════
       FORM SUBMISSION
    ═══════════════════════════════════════════════════════════ */
    const FormSubmit = (() => {

      function getFormData() {
        const fd = new FormData(DOM.form);
        return {
          name:          fd.get('reportName'),
          type:          fd.get('reportType'),
          startDate:     fd.get('startDate'),
          endDate:       fd.get('endDate'),
          warehouse:     fd.get('warehouse') || 'All',
          format:        fd.get('format'),
          includeCharts: fd.get('includeCharts') === 'on',
          description:   fd.get('description'),
        };
      }

      function handleSubmit(e) {
        e.preventDefault();
        if (!FormValidator.validate()) return;

        const btn = DOM.generateReportBtn;
        const originalHTML = btn.innerHTML;

        btn.innerHTML = `
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
               stroke-width="2.2" stroke-linecap="round" class="spin-icon">
            <path d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" opacity="0.2"/>
            <path d="M12 3a9 9 0 019 9"/>
          </svg>
          Generating...
        `;
        btn.disabled = true;

        const reportData = getFormData();

        setTimeout(() => {
          btn.innerHTML = originalHTML;
          btn.disabled  = false;

          ReportList.addReport(reportData);
          Modal.close();
          DOM.form.reset();

          const today = new Date();
          const firstOfMonth = new Date(today.getFullYear(), today.getMonth(), 1);
          DOM.endDate.value   = formatDateInput(today);
          DOM.startDate.value = formatDateInput(firstOfMonth);

          Toast.show('Report created successfully', `"${reportData.name}" is being generated.`);
        }, 1400);
      }

      function init() {
        DOM.generateReportBtn.addEventListener('click', handleSubmit);
        DOM.form.addEventListener('submit', handleSubmit);
      }

      return { init };
    })();


    /* ═══════════════════════════════════════════════════════════
       REPORT LIST MODULE
    ═══════════════════════════════════════════════════════════ */
    const ReportList = (() => {

      const iconMap = {
        sales:       { color: 'blue' },
        inventory:   { color: 'purple' },
        order:       { color: 'orange' },
        performance: { color: 'teal' },
      };

      const typeLabels = {
        sales:       'Sales Report',
        inventory:   'Inventory Report',
        order:       'Order Report',
        performance: 'Performance Report',
      };

      const formatMap = { pdf: 'PDF', excel: 'Excel', csv: 'CSV' };

      const svgIcons = {
        sales:       `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg>`,
        inventory:   `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M20.59 13.41l-7.17 7.17a2 2 0 01-2.83 0L2 12V2h10l8.59 8.59a2 2 0 010 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>`,
        order:       `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="2"/><line x1="9" y1="12" x2="15" y2="12"/><line x1="9" y1="16" x2="13" y2="16"/></svg>`,
        performance: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>`,
      };

      const downloadSVG = `<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>`;
      const viewSVG     = `<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>`;

      function createListItem(data) {
        const cfg       = iconMap[data.type] || iconMap.sales;
        const typeLabel = typeLabels[data.type] || 'Sales Report';
        const fmtLabel  = formatMap[data.format] || 'PDF';
        const icon      = svgIcons[data.type]  || svgIcons.sales;

        const li = document.createElement('li');
        li.className = 'report-item';
        li.setAttribute('data-id', Date.now());
        li.innerHTML = `
          <div class="report-item-icon ${cfg.color}">${icon}</div>
          <div class="report-item-info">
            <span class="report-name">${escapeHtml(data.name)}</span>
            <span class="report-meta">${typeLabel} &bull; ${fmtLabel}</span>
          </div>
          <div class="report-item-right">
            <span class="report-date">Just now</span>
            <div class="report-actions">
              <button class="icon-btn-sm" title="Download" aria-label="Download report">${downloadSVG}</button>
              <button class="icon-btn-sm" title="View" aria-label="View report">${viewSVG}</button>
            </div>
          </div>
        `;

        li.style.opacity   = '0';
        li.style.transform = 'translateY(-10px)';
        li.style.transition = 'opacity 0.35s ease, transform 0.35s ease';
        return li;
      }

      function addReport(data) {
        const list = document.getElementById('reportList');
        if (!list) return;
        const li = createListItem(data);
        list.insertBefore(li, list.firstChild);
        requestAnimationFrame(() => {
          requestAnimationFrame(() => {
            li.style.opacity   = '1';
            li.style.transform = 'translateY(0)';
          });
        });
      }

      function init() {
        DOM.viewAllBtn && DOM.viewAllBtn.addEventListener('click', () => {
          Toast.show('Loading all reports...', 'Fetching the complete report history.', 'info');
        });
      }

      return { init, addReport };
    })();


    /* ═══════════════════════════════════════════════════════════
       TOAST MODULE
    ═══════════════════════════════════════════════════════════ */
    const Toast = (() => {

      function show(title, sub = '', type = 'success') {
        if (State.toastTimer) clearTimeout(State.toastTimer);

        DOM.toastTitle.textContent = title;
        DOM.toastSub.textContent   = sub;

        const borderColors = {
          success: 'var(--color-success)',
          info:    'var(--color-primary)',
          warning: 'var(--color-warning)',
          error:   'var(--color-danger)',
        };
        const iconBgs = {
          success: 'var(--color-success-light)',
          info:    'rgba(79,142,247,0.1)',
          warning: 'rgba(245,158,11,0.1)',
          error:   'var(--color-danger-light)',
        };
        const iconColors = {
          success: 'var(--color-success)',
          info:    'var(--color-primary)',
          warning: 'var(--color-warning)',
          error:   'var(--color-danger)',
        };

        DOM.toast.style.borderLeftColor = borderColors[type] || borderColors.success;
        const iconEl = DOM.toast.querySelector('.toast-icon');
        if (iconEl) {
          iconEl.style.background = iconBgs[type] || iconBgs.success;
          iconEl.style.color      = iconColors[type] || iconColors.success;
        }

        DOM.toast.classList.add('is-visible');
        State.toastTimer = setTimeout(hide, 4000);
      }

      function hide() {
        DOM.toast.classList.remove('is-visible');
      }

      function init() {
        DOM.toastClose && DOM.toastClose.addEventListener('click', () => {
          if (State.toastTimer) clearTimeout(State.toastTimer);
          hide();
        });
      }

      return { init, show, hide };
    })();


    /* ═══════════════════════════════════════════════════════════
       CHARTS MODULE
    ═══════════════════════════════════════════════════════════ */
    const Charts = (() => {

      function setDefaults() {
        if (typeof Chart === 'undefined') return;
        Chart.defaults.font.family  = "'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif";
        Chart.defaults.font.size    = 11;
        Chart.defaults.color        = '#94a3b8';
        Chart.defaults.plugins.legend.display           = false;
        Chart.defaults.plugins.tooltip.cornerRadius     = 8;
        Chart.defaults.plugins.tooltip.padding          = 10;
        Chart.defaults.plugins.tooltip.boxPadding       = 5;
        Chart.defaults.plugins.tooltip.titleFont        = { weight: '600', size: 12 };
        Chart.defaults.plugins.tooltip.bodyFont         = { size: 11 };
        Chart.defaults.plugins.tooltip.backgroundColor  = 'rgba(15, 23, 42, 0.88)';
        Chart.defaults.plugins.tooltip.borderColor      = 'rgba(255,255,255,0.08)';
        Chart.defaults.plugins.tooltip.borderWidth      = 1;
      }

      function buildGradient(ctx, chartArea, r, g, b) {
        if (!chartArea) return `rgba(${r},${g},${b},0.2)`;
        const gradient = ctx.createLinearGradient(0, chartArea.top, 0, chartArea.bottom);
        gradient.addColorStop(0, `rgba(${r},${g},${b},0.3)`);
        gradient.addColorStop(1, `rgba(${r},${g},${b},0.02)`);
        return gradient;
      }

      function createSalesChart(data) {
        if (!DOM.salesChart || typeof Chart === 'undefined') return null;
        let gradient;
        return new Chart(DOM.salesChart, {
          type: 'line',
          data: {
            labels: data.labels,
            datasets: [{
              data: data.values,
              borderColor: '#4f8ef7',
              borderWidth: 2.5,
              pointBackgroundColor: '#4f8ef7',
              pointBorderColor: '#fff',
              pointBorderWidth: 2,
              pointRadius: 4,
              pointHoverRadius: 6,
              fill: true,
              backgroundColor: (ctx) => {
                const { chart } = ctx;
                const { ctx: c, chartArea } = chart;
                if (!chartArea) return 'transparent';
                if (!gradient || chart.width !== chart._prevW) {
                  gradient = buildGradient(c, chartArea, 79, 142, 247);
                  chart._prevW = chart.width;
                }
                return gradient;
              },
              tension: 0.42,
            }],
          },
          options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
              tooltip: { callbacks: { label: (ctx) => ` $${ctx.parsed.y.toLocaleString()}` } },
            },
            scales: {
              x: {
                grid: { color: 'rgba(226,232,240,0.6)', drawBorder: false },
                border: { display: false },
                ticks: { color: '#94a3b8', padding: 6 },
              },
              y: {
                grid: { color: 'rgba(226,232,240,0.6)', drawBorder: false },
                border: { display: false },
                ticks: {
                  color: '#94a3b8',
                  padding: 8,
                  callback: (v) => '$' + (v >= 1000 ? (v / 1000).toFixed(0) + 'k' : v),
                },
              },
            },
          },
        });
      }

      function createOrdersChart(data) {
        if (!DOM.ordersChart || typeof Chart === 'undefined') return null;
        let gradient;
        return new Chart(DOM.ordersChart, {
          type: 'bar',
          data: {
            labels: data.labels,
            datasets: [{
              data: data.values,
              backgroundColor: (ctx) => {
                const { chart } = ctx;
                const { ctx: c, chartArea } = chart;
                if (!chartArea) return 'rgba(139,92,246,0.6)';
                if (!gradient || chart.width !== chart._prevW) {
                  gradient = buildGradient(c, chartArea, 139, 92, 246);
                  chart._prevW = chart.width;
                }
                return gradient;
              },
              borderColor: '#8b5cf6',
              borderWidth: 1.5,
              borderRadius: 6,
              borderSkipped: false,
              hoverBackgroundColor: 'rgba(139,92,246,0.75)',
            }],
          },
          options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
              tooltip: { callbacks: { label: (ctx) => ` ${ctx.parsed.y} orders` } },
            },
            scales: {
              x: {
                grid: { display: false, drawBorder: false },
                border: { display: false },
                ticks: { color: '#94a3b8', padding: 6 },
              },
              y: {
                grid: { color: 'rgba(226,232,240,0.6)', drawBorder: false },
                border: { display: false },
                ticks: { color: '#94a3b8', padding: 8 },
              },
            },
          },
        });
      }

      function updateCharts(tab) {
        if (State.charts.sales) {
          State.charts.sales.data.labels = ChartData.sales[tab].labels;
          State.charts.sales.data.datasets[0].data = ChartData.sales[tab].values;
          State.charts.sales.update('active');
        }
        if (State.charts.orders) {
          State.charts.orders.data.labels = ChartData.orders[tab].labels;
          State.charts.orders.data.datasets[0].data = ChartData.orders[tab].values;
          State.charts.orders.update('active');
        }
      }

      function init() {
        setDefaults();
        requestAnimationFrame(() => {
          State.charts.sales  = createSalesChart(ChartData.sales.monthly);
          State.charts.orders = createOrdersChart(ChartData.orders.monthly);
        });

        DOM.chartTabs.forEach(tab => {
          tab.addEventListener('click', () => {
            DOM.chartTabs.forEach(t => t.classList.remove('active'));
            tab.classList.add('active');
            State.activeTab = tab.dataset.tab;
            updateCharts(State.activeTab);
          });
        });
      }

      return { init, updateCharts };
    })();


    /* ═══════════════════════════════════════════════════════════
       SEARCH
    ═══════════════════════════════════════════════════════════ */
    const Search = (() => {
      let debounceTimer = null;

      function filterReportList(query) {
        const items = document.querySelectorAll('.report-item');
        let visibleCount = 0;

        items.forEach(item => {
          const name = item.querySelector('.report-name')?.textContent.toLowerCase() || '';
          const meta = item.querySelector('.report-meta')?.textContent.toLowerCase() || '';
          const matches = name.includes(query) || meta.includes(query) || query === '';
          item.style.display = matches ? '' : 'none';
          if (matches) visibleCount++;
        });

        const existing = document.getElementById('noResults');
        if (!query || visibleCount > 0) {
          if (existing) existing.remove();
        } else if (!existing) {
          const list = document.getElementById('reportList');
          const el = document.createElement('li');
          el.id = 'noResults';
          el.style.cssText = 'text-align:center;padding:28px;color:var(--color-text-muted);font-size:var(--font-size-sm);';
          el.textContent = `No reports match "${query}"`;
          list.appendChild(el);
        }
      }

      function init() {
        const input = document.querySelector('.search-input');
        if (!input) return;
        input.addEventListener('input', (e) => {
          clearTimeout(debounceTimer);
          debounceTimer = setTimeout(() => {
            filterReportList(e.target.value.trim().toLowerCase());
          }, 250);
        });
      }

      return { init };
    })();


    /* ═══════════════════════════════════════════════════════════
       REPORT ITEM CLICK DELEGATION
    ═══════════════════════════════════════════════════════════ */
    function initReportItemClicks() {
      document.getElementById('reportList')?.addEventListener('click', (e) => {
        if (e.target.closest('[title="Download"]')) {
          const name = e.target.closest('.report-item')?.querySelector('.report-name')?.textContent || 'Report';
          Toast.show('Download started', `"${name}" is downloading.`, 'success');
          return;
        }
        if (e.target.closest('[title="View"]')) {
          const name = e.target.closest('.report-item')?.querySelector('.report-name')?.textContent || 'Report';
          Toast.show('Opening report', `Viewing "${name}".`, 'info');
        }
      });
    }


    /* ═══════════════════════════════════════════════════════════
       MISC BUTTON HANDLERS
    ═══════════════════════════════════════════════════════════ */
    function initMiscButtons() {
      DOM.exportBtn   && DOM.exportBtn.addEventListener('click',   () => Toast.show('Export started',    'Your report export is being prepared.',       'info'));
      DOM.scheduleBtn && DOM.scheduleBtn.addEventListener('click', () => Toast.show('Schedule Report',   'Report scheduling feature coming soon.',      'info'));
      DOM.logoutBtn   && DOM.logoutBtn.addEventListener('click',   () => Toast.show('Logged out',        'You have been signed out successfully.',       'info'));

      const drInput = document.getElementById('dateRangeInput');
      drInput && drInput.addEventListener('click', () => Toast.show('Date range picker', 'Date range selector available in production.', 'info'));
    }


    /* ═══════════════════════════════════════════════════════════
       UTILITY FUNCTIONS
    ═══════════════════════════════════════════════════════════ */
    function formatDateInput(date) {
      const y = date.getFullYear();
      const m = String(date.getMonth() + 1).padStart(2, '0');
      const d = String(date.getDate()).padStart(2, '0');
      return `${y}-${m}-${d}`;
    }

    function escapeHtml(str) {
      const div = document.createElement('div');
      div.textContent = str;
      return div.innerHTML;
    }


    /* ═══════════════════════════════════════════════════════════
       APP INITIALIZER
    ═══════════════════════════════════════════════════════════ */
    function init() {
      Sidebar.init();
      Modal.init();
      FormSubmit.init();
      ReportList.init();
      Toast.init();
      Charts.init();
      Search.init();
      initReportItemClicks();
      initMiscButtons();
      console.log('%c OMS Reports — Ready ✓', 'color:#4f8ef7;font-weight:bold;font-size:12px;');
    }

    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', init);
    } else {
      init();
    }
  </script>
</body>
</html>
