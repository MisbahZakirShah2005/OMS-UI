<!DOCTYPE html>
<html lang="en">
<head>
     <?php include 'partials/head.php'; ?>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>OMS Admin – Fulfillment Dashboard</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />


  <link rel="stylesheet" href="assets/css/fulfilment.css">
  <link rel="stylesheet" href="assets/css/topbar.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet" />

</head>
<body>

  <!-- ======================================================
       SIDEBAR
  ====================================================== -->
  <aside class="sidebar" role="navigation" aria-label="Main navigation">

          <?php
      // Dynamically set the page title based on the current
      include 'partials/sidebar.php';
    ?>
  </aside>

  <!-- ======================================================
       MAIN WRAPPER
  ====================================================== -->
  <div class="main-wrapper">

    <!-- TOP HEADER -->
    <header class="top-header" role="banner">

   
<main class="main">
  <header class="topbar">
    <header class="top-header">
        <?php include 'partials/topbar.php'; ?>
    </header>
  </header>
    </header>

    <!-- PAGE CONTENT -->
    <main class="page-content" id="main-content">

      <!-- Page header -->
      <div class="page-header">
        <div class="page-header__left">
          <h1 class="page-header__title">Fulfillment</h1>
          <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="dashboard.php">Home</a>
            <svg class="breadcrumb__sep" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
              <path d="M9 18l6-6-6-6"/>
            </svg>
            <a href="orders.php">Orders</a>
            <svg class="breadcrumb__sep" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
              <path d="M9 18l6-6-6-6"/>
            </svg>
            <span>Fulfillment</span>
          </nav>
        </div>
        <div class="page-header__actions">
          <button class="btn btn--secondary" aria-label="Export data">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4M7 10l5 5 5-5M12 15V3"/>
            </svg>
            Export
          </button>
          <button class="btn btn--secondary" aria-label="Import data">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4M17 8l-5-5-5 5M12 3v12"/>
            </svg>
            Import
          </button>
          <button class="btn btn--primary" id="open-modal-btn" aria-label="Create new fulfillment">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="12" cy="12" r="10"/><path d="M12 8v8M8 12h8"/>
            </svg>
            Create Fulfillment
          </button>
        </div>
      </div>

      <!-- Stats Grid -->
      <section class="stats-grid" aria-label="Fulfillment statistics">

        <!-- New Orders -->
        <article class="stat-card stat-card--new">
          <div class="stat-card__top">
            <div class="stat-card__icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/><path d="M12 8v8M8 12h8"/>
              </svg>
            </div>
            <span class="stat-card__badge badge--up" aria-label="12% increase">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 15l-6-6-6 6"/></svg>
              12%
            </span>
          </div>
          <div>
            <div class="stat-card__number" aria-label="284 new orders">284</div>
            <div class="stat-card__label">New Orders</div>
          </div>
          <div class="stat-card__footer">
            <strong>+34</strong> orders since yesterday
          </div>
        </article>

        <!-- In Progress -->
        <article class="stat-card stat-card--progress">
          <div class="stat-card__top">
            <div class="stat-card__icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 22C6.48 22 2 17.52 2 12S6.48 2 12 2s10 4.48 10 10"/>
                <polyline points="12 6 12 12 16 14"/>
              </svg>
            </div>
            <span class="stat-card__badge badge--up" aria-label="8% increase">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 15l-6-6-6 6"/></svg>
              8%
            </span>
          </div>
          <div>
            <div class="stat-card__number" aria-label="147 orders in progress">147</div>
            <div class="stat-card__label">Orders in Progress</div>
          </div>
          <div class="stat-card__footer">
            <strong>23</strong> updated in last hour
          </div>
        </article>

        <!-- Shipped -->
        <article class="stat-card stat-card--shipped">
          <div class="stat-card__top">
            <div class="stat-card__icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M1 3h15v13H1zM16 8h4l3 3v5h-7V8z"/>
                <circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/>
              </svg>
            </div>
            <span class="stat-card__badge badge--up" aria-label="24% increase">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 15l-6-6-6 6"/></svg>
              24%
            </span>
          </div>
          <div>
            <div class="stat-card__number" aria-label="1,892 shipped orders">1,892</div>
            <div class="stat-card__label">Shipped Orders</div>
          </div>
          <div class="stat-card__footer">
            <strong>98.3%</strong> on-time delivery rate
          </div>
        </article>

        <!-- Delayed -->
        <article class="stat-card stat-card--delayed">
          <div class="stat-card__top">
            <div class="stat-card__icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                <path d="M12 9v4M12 17h.01"/>
              </svg>
            </div>
            <span class="stat-card__badge badge--down" aria-label="3% decrease">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M6 9l6 6 6-6"/></svg>
              3%
            </span>
          </div>
          <div>
            <div class="stat-card__number" aria-label="18 delayed orders">18</div>
            <div class="stat-card__label">Delayed Orders</div>
          </div>
          <div class="stat-card__footer">
            <strong>5</strong> require immediate action
          </div>
        </article>

      </section>

      <!-- Table Section -->
      <section class="table-section" aria-label="Fulfillment overview table">

        <div class="table-section__header">
          <div>
            <div class="table-section__title">Fulfillment Overview</div>
            <div class="table-section__subtitle">Showing 8 of 284 fulfillments</div>
          </div>

          <div class="table-toolbar">
            <!-- View toggle -->
            <div class="view-toggle" role="group" aria-label="View mode">
              <button class="view-toggle__btn active" id="grid-view-btn" aria-pressed="true" aria-label="Grid view">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/>
                  <rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/>
                </svg>
              </button>
              <button class="view-toggle__btn" id="list-view-btn" aria-pressed="false" aria-label="List view">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/>
                  <line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/>
                  <line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/>
                </svg>
              </button>
            </div>

            <!-- Filter -->
            <select class="filter-select" aria-label="Filter by status">
              <option value="">All Status</option>
              <option value="new">New</option>
              <option value="processing">Processing</option>
              <option value="shipped">Shipped</option>
              <option value="delayed">Delayed</option>
            </select>

            <!-- Table Search -->
            <div class="table-search">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/>
              </svg>
              <input type="search" placeholder="Search table…" aria-label="Search table" />
            </div>
          </div>
        </div>

        <!-- Table -->
        <div class="table-wrap">
          <table aria-label="Fulfillment orders">
            <thead>
              <tr>
                <th><input type="checkbox" class="cb" aria-label="Select all orders" id="select-all" /></th>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Status</th>
                <th>Warehouse</th>
                <th>Items</th>
                <th>Total</th>
                <th>Date</th>
                <th><span class="sr-only">Actions</span></th>
              </tr>
            </thead>
            <tbody>

              <!-- Row 1 -->
              <tr>
                <td><input type="checkbox" class="cb" aria-label="Select order ORD-8821" /></td>
                <td><span class="order-id">#ORD-8821</span></td>
                <td>
                  <div class="customer-cell">
                    <div class="cust-avatar" style="background:linear-gradient(135deg,#4f6ef7,#7b94fa)">JM</div>
                    <div>
                      <div class="cust-name">James Mitchell</div>
                      <div class="cust-sub">j.mitchell@email.com</div>
                    </div>
                  </div>
                </td>
                <td><span class="status-badge status-badge--new">New</span></td>
                <td>
                  <div class="warehouse-pill">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/></svg>
                    Warehouse A
                  </div>
                </td>
                <td>6</td>
                <td><span class="total-val">$1,240.00</span></td>
                <td><span class="date-val">Jun 18, 2025</span></td>
                <td>
                  <div class="row-actions">
                    <button class="row-btn" aria-label="View order ORD-8821">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                    <button class="row-btn" aria-label="Edit order ORD-8821">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                    </button>
                  </div>
                </td>
              </tr>

              <!-- Row 2 -->
              <tr>
                <td><input type="checkbox" class="cb" aria-label="Select order ORD-8820" /></td>
                <td><span class="order-id">#ORD-8820</span></td>
                <td>
                  <div class="customer-cell">
                    <div class="cust-avatar" style="background:linear-gradient(135deg,#f0a500,#f7c948)">EP</div>
                    <div>
                      <div class="cust-name">Emma Pearson</div>
                      <div class="cust-sub">emma.p@mail.co</div>
                    </div>
                  </div>
                </td>
                <td><span class="status-badge status-badge--processing">Processing</span></td>
                <td>
                  <div class="warehouse-pill">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/></svg>
                    Warehouse B
                  </div>
                </td>
                <td>14</td>
                <td><span class="total-val">$3,875.50</span></td>
                <td><span class="date-val">Jun 18, 2025</span></td>
                <td>
                  <div class="row-actions">
                    <button class="row-btn" aria-label="View order ORD-8820">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                    <button class="row-btn" aria-label="Edit order ORD-8820">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                    </button>
                  </div>
                </td>
              </tr>

              <!-- Row 3 -->
              <tr>
                <td><input type="checkbox" class="cb" aria-label="Select order ORD-8819" /></td>
                <td><span class="order-id">#ORD-8819</span></td>
                <td>
                  <div class="customer-cell">
                    <div class="cust-avatar" style="background:linear-gradient(135deg,#27ae60,#58d68d)">RC</div>
                    <div>
                      <div class="cust-name">Robert Chen</div>
                      <div class="cust-sub">r.chen@biz.net</div>
                    </div>
                  </div>
                </td>
                <td><span class="status-badge status-badge--shipped">Shipped</span></td>
                <td>
                  <div class="warehouse-pill">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/></svg>
                    Warehouse C
                  </div>
                </td>
                <td>3</td>
                <td><span class="total-val">$540.00</span></td>
                <td><span class="date-val">Jun 17, 2025</span></td>
                <td>
                  <div class="row-actions">
                    <button class="row-btn" aria-label="View order ORD-8819">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                    <button class="row-btn" aria-label="Edit order ORD-8819">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                    </button>
                  </div>
                </td>
              </tr>

              <!-- Row 4 -->
              <tr>
                <td><input type="checkbox" class="cb" aria-label="Select order ORD-8818" /></td>
                <td><span class="order-id">#ORD-8818</span></td>
                <td>
                  <div class="customer-cell">
                    <div class="cust-avatar" style="background:linear-gradient(135deg,#e74c3c,#f1948a)">AL</div>
                    <div>
                      <div class="cust-name">Ava Laurent</div>
                      <div class="cust-sub">avalaurent@inbox.fr</div>
                    </div>
                  </div>
                </td>
                <td><span class="status-badge status-badge--delayed">Delayed</span></td>
                <td>
                  <div class="warehouse-pill">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/></svg>
                    Warehouse A
                  </div>
                </td>
                <td>9</td>
                <td><span class="total-val">$2,100.75</span></td>
                <td><span class="date-val">Jun 16, 2025</span></td>
                <td>
                  <div class="row-actions">
                    <button class="row-btn" aria-label="View order ORD-8818">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                    <button class="row-btn" aria-label="Edit order ORD-8818">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                    </button>
                  </div>
                </td>
              </tr>

              <!-- Row 5 -->
              <tr>
                <td><input type="checkbox" class="cb" aria-label="Select order ORD-8817" /></td>
                <td><span class="order-id">#ORD-8817</span></td>
                <td>
                  <div class="customer-cell">
                    <div class="cust-avatar" style="background:linear-gradient(135deg,#8e44ad,#bb8fce)">DK</div>
                    <div>
                      <div class="cust-name">Daniel Kim</div>
                      <div class="cust-sub">dkim@techcorp.io</div>
                    </div>
                  </div>
                </td>
                <td><span class="status-badge status-badge--shipped">Shipped</span></td>
                <td>
                  <div class="warehouse-pill">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/></svg>
                    Warehouse B
                  </div>
                </td>
                <td>21</td>
                <td><span class="total-val">$6,499.00</span></td>
                <td><span class="date-val">Jun 15, 2025</span></td>
                <td>
                  <div class="row-actions">
                    <button class="row-btn" aria-label="View order ORD-8817">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                    <button class="row-btn" aria-label="Edit order ORD-8817">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                    </button>
                  </div>
                </td>
              </tr>

              <!-- Row 6 -->
              <tr>
                <td><input type="checkbox" class="cb" aria-label="Select order ORD-8816" /></td>
                <td><span class="order-id">#ORD-8816</span></td>
                <td>
                  <div class="customer-cell">
                    <div class="cust-avatar" style="background:linear-gradient(135deg,#16a085,#76d7c4)">SO</div>
                    <div>
                      <div class="cust-name">Sophie O'Brien</div>
                      <div class="cust-sub">s.obrien@shop.ie</div>
                    </div>
                  </div>
                </td>
                <td><span class="status-badge status-badge--processing">Processing</span></td>
                <td>
                  <div class="warehouse-pill">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/></svg>
                    Warehouse C
                  </div>
                </td>
                <td>7</td>
                <td><span class="total-val">$890.25</span></td>
                <td><span class="date-val">Jun 15, 2025</span></td>
                <td>
                  <div class="row-actions">
                    <button class="row-btn" aria-label="View order ORD-8816">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                    <button class="row-btn" aria-label="Edit order ORD-8816">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                    </button>
                  </div>
                </td>
              </tr>

              <!-- Row 7 -->
              <tr>
                <td><input type="checkbox" class="cb" aria-label="Select order ORD-8815" /></td>
                <td><span class="order-id">#ORD-8815</span></td>
                <td>
                  <div class="customer-cell">
                    <div class="cust-avatar" style="background:linear-gradient(135deg,#d35400,#f0b27a)">MR</div>
                    <div>
                      <div class="cust-name">Marcus Reed</div>
                      <div class="cust-sub">mreed@domain.us</div>
                    </div>
                  </div>
                </td>
                <td><span class="status-badge status-badge--new">New</span></td>
                <td>
                  <div class="warehouse-pill">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/></svg>
                    Warehouse A
                  </div>
                </td>
                <td>2</td>
                <td><span class="total-val">$312.00</span></td>
                <td><span class="date-val">Jun 14, 2025</span></td>
                <td>
                  <div class="row-actions">
                    <button class="row-btn" aria-label="View order ORD-8815">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                    <button class="row-btn" aria-label="Edit order ORD-8815">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                    </button>
                  </div>
                </td>
              </tr>

              <!-- Row 8 -->
              <tr>
                <td><input type="checkbox" class="cb" aria-label="Select order ORD-8814" /></td>
                <td><span class="order-id">#ORD-8814</span></td>
                <td>
                  <div class="customer-cell">
                    <div class="cust-avatar" style="background:linear-gradient(135deg,#2980b9,#7fb3d3)">LT</div>
                    <div>
                      <div class="cust-name">Lena Torres</div>
                      <div class="cust-sub">ltorres@mymail.es</div>
                    </div>
                  </div>
                </td>
                <td><span class="status-badge status-badge--delayed">Delayed</span></td>
                <td>
                  <div class="warehouse-pill">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/></svg>
                    Warehouse B
                  </div>
                </td>
                <td>18</td>
                <td><span class="total-val">$4,220.00</span></td>
                <td><span class="date-val">Jun 13, 2025</span></td>
                <td>
                  <div class="row-actions">
                    <button class="row-btn" aria-label="View order ORD-8814">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                    <button class="row-btn" aria-label="Edit order ORD-8814">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                    </button>
                  </div>
                </td>
              </tr>

            </tbody>
          </table>
        </div>

        <!-- Table Footer / Pagination -->
        <div class="table-footer">
          <div class="table-footer__info">Showing <strong>1–8</strong> of <strong>284</strong> entries</div>
          <nav class="pagination" aria-label="Table pagination">
            <button class="page-btn" aria-label="Previous page">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M15 18l-6-6 6-6"/></svg>
            </button>
            <button class="page-btn active" aria-current="page" aria-label="Page 1">1</button>
            <button class="page-btn" aria-label="Page 2">2</button>
            <button class="page-btn" aria-label="Page 3">3</button>
            <button class="page-btn" aria-label="…">…</button>
            <button class="page-btn" aria-label="Page 36">36</button>
            <button class="page-btn" aria-label="Next page">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 18l6-6-6-6"/></svg>
            </button>
          </nav>
        </div>

      </section>
    </main>
  </div>

  <!-- ======================================================
       MODAL
  ====================================================== -->
  <div class="modal-overlay" id="modal-overlay" role="dialog" aria-modal="true" aria-labelledby="modal-title" aria-describedby="modal-desc">
    <div class="modal" id="modal">

      <!-- Modal Header -->
      <div class="modal__header">
        <div class="modal__header-left">
          <div class="modal__icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M1 3h15v13H1zM16 8h4l3 3v5h-7V8z"/>
              <circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/>
            </svg>
          </div>
          <div>
            <div class="modal__title" id="modal-title">Create Fulfillment</div>
            <div class="modal__subtitle" id="modal-desc">Fill in the details to create a new fulfillment record</div>
          </div>
        </div>
        <button class="modal__close" id="modal-close-btn" aria-label="Close dialog">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
            <path d="M18 6L6 18M6 6l12 12"/>
          </svg>
        </button>
      </div>

      <!-- Modal Body -->
      <div class="modal__body">
        <form class="form-grid" id="fulfillment-form" novalidate>

          <div class="form-group">
            <label class="form-label" for="field-order-id">Order ID <span aria-hidden="true">*</span></label>
            <input
              class="form-control"
              type="text"
              id="field-order-id"
              name="order_id"
              placeholder="e.g. ORD-9001"
              required
              autocomplete="off"
            />
          </div>

          <div class="form-group">
            <label class="form-label" for="field-customer-name">Customer Name <span aria-hidden="true">*</span></label>
            <input
              class="form-control"
              type="text"
              id="field-customer-name"
              name="customer_name"
              placeholder="Full name"
              required
              autocomplete="off"
            />
          </div>

          <div class="form-group">
            <label class="form-label" for="field-warehouse">Warehouse <span aria-hidden="true">*</span></label>
            <select class="form-control" id="field-warehouse" name="warehouse" required>
              <option value="" disabled selected>Select warehouse</option>
              <option value="a">Warehouse A — New York</option>
              <option value="b">Warehouse B — Los Angeles</option>
              <option value="c">Warehouse C — Chicago</option>
              <option value="d">Warehouse D — Houston</option>
            </select>
          </div>

          <div class="form-group">
            <label class="form-label" for="field-items">Items Count <span aria-hidden="true">*</span></label>
            <input
              class="form-control"
              type="number"
              id="field-items"
              name="items_count"
              placeholder="0"
              min="1"
              required
            />
          </div>

          <div class="form-group full-width">
            <label class="form-label" for="field-status">Status <span aria-hidden="true">*</span></label>
            <select class="form-control" id="field-status" name="status" required>
              <option value="" disabled selected>Select status</option>
              <option value="new">New</option>
              <option value="processing">Processing</option>
              <option value="shipped">Shipped</option>
              <option value="delayed">Delayed</option>
            </select>
          </div>

          <div class="form-group full-width">
            <label class="form-label" for="field-notes">Notes</label>
            <textarea
              class="form-control"
              id="field-notes"
              name="notes"
              placeholder="Add any additional notes or special instructions…"
            ></textarea>
            <div class="form-hint">Optional — max 500 characters</div>
          </div>

        </form>
      </div>

      <!-- Modal Footer -->
      <div class="modal__footer">
        <button class="btn btn--secondary" id="modal-cancel-btn" type="button">
          Cancel
        </button>
        <button class="btn btn--primary" id="modal-submit-btn" type="button">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="20 6 9 17 4 12"/>
          </svg>
          Create Fulfillment
        </button>
      </div>

    </div>
  </div>

  <!-- ======================================================
       JAVASCRIPT
  ====================================================== -->
  <script>
    'use strict';

    /* ----------------------------------------------------------
       MODAL CONTROLLER
    ---------------------------------------------------------- */
    const modalOverlay   = document.getElementById('modal-overlay');
    const modal          = document.getElementById('modal');
    const openModalBtn   = document.getElementById('open-modal-btn');
    const closeModalBtn  = document.getElementById('modal-close-btn');
    const cancelModalBtn = document.getElementById('modal-cancel-btn');
    const submitModalBtn = document.getElementById('modal-submit-btn');
    const fulfillmentForm = document.getElementById('fulfillment-form');

    function openModal() {
      modalOverlay.classList.add('open');
      document.body.style.overflow = 'hidden';
      // Focus the first focusable field for accessibility
      setTimeout(() => {
        const firstInput = modal.querySelector('input, select, textarea');
        if (firstInput) firstInput.focus();
      }, 320);
    }

    function closeModal() {
      modalOverlay.classList.remove('open');
      document.body.style.overflow = '';
      // Reset form on close
      fulfillmentForm.reset();
    }

    // Open modal
    openModalBtn.addEventListener('click', openModal);

    // Close via X button
    closeModalBtn.addEventListener('click', closeModal);

    // Close via Cancel button
    cancelModalBtn.addEventListener('click', closeModal);

    // Close via overlay click (outside modal card)
    modalOverlay.addEventListener('click', function (e) {
      if (e.target === modalOverlay) {
        closeModal();
      }
    });

    // Close via ESC key
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && modalOverlay.classList.contains('open')) {
        closeModal();
      }
    });

    // Submit (UI only)
    submitModalBtn.addEventListener('click', function () {
      // Basic HTML5 validation feedback
      const inputs = fulfillmentForm.querySelectorAll('[required]');
      let allValid = true;

      inputs.forEach(function (input) {
        if (!input.value.trim()) {
          input.style.borderColor = '#e74c3c';
          input.style.boxShadow = '0 0 0 3px rgba(231,76,60,.12)';
          allValid = false;
        } else {
          input.style.borderColor = '';
          input.style.boxShadow = '';
        }
      });

      if (!allValid) return;

      // Visual success feedback
      submitModalBtn.textContent = '✓ Fulfillment Created!';
      submitModalBtn.style.background = '#27ae60';
      submitModalBtn.style.borderColor = '#27ae60';
      submitModalBtn.style.boxShadow = '0 4px 14px rgba(39,174,96,.35)';

      setTimeout(() => {
        submitModalBtn.innerHTML = `
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="width:15px;height:15px">
            <polyline points="20 6 9 17 4 12"/>
          </svg>
          Create Fulfillment
        `;
        submitModalBtn.style.background = '';
        submitModalBtn.style.borderColor = '';
        submitModalBtn.style.boxShadow = '';
        closeModal();
      }, 1400);
    });

    // Re-validate field on input
    fulfillmentForm.querySelectorAll('[required]').forEach(function (input) {
      input.addEventListener('input', function () {
        if (input.value.trim()) {
          input.style.borderColor = '';
          input.style.boxShadow = '';
        }
      });
    });

    /* ----------------------------------------------------------
       VIEW TOGGLE (Grid / List) – cosmetic only
    ---------------------------------------------------------- */
    const gridViewBtn = document.getElementById('grid-view-btn');
    const listViewBtn = document.getElementById('list-view-btn');

    gridViewBtn.addEventListener('click', function () {
      gridViewBtn.classList.add('active');
      gridViewBtn.setAttribute('aria-pressed', 'true');
      listViewBtn.classList.remove('active');
      listViewBtn.setAttribute('aria-pressed', 'false');
    });

    listViewBtn.addEventListener('click', function () {
      listViewBtn.classList.add('active');
      listViewBtn.setAttribute('aria-pressed', 'true');
      gridViewBtn.classList.remove('active');
      gridViewBtn.setAttribute('aria-pressed', 'false');
    });

    /* ----------------------------------------------------------
       SELECT ALL CHECKBOX
    ---------------------------------------------------------- */
    const selectAllCb = document.getElementById('select-all');
    const rowCheckboxes = document.querySelectorAll('tbody .cb');

    selectAllCb.addEventListener('change', function () {
      rowCheckboxes.forEach(function (cb) {
        cb.checked = selectAllCb.checked;
      });
    });

    rowCheckboxes.forEach(function (cb) {
      cb.addEventListener('change', function () {
        const allChecked = [...rowCheckboxes].every(function (c) { return c.checked; });
        const someChecked = [...rowCheckboxes].some(function (c) { return c.checked; });
        selectAllCb.checked = allChecked;
        selectAllCb.indeterminate = someChecked && !allChecked;
      });
    });

    /* ----------------------------------------------------------
       PAGINATION – highlight clicked page
    ---------------------------------------------------------- */
    const pageButtons = document.querySelectorAll('.page-btn');

    pageButtons.forEach(function (btn) {
      btn.addEventListener('click', function () {
        // Only update active for numbered pages (not arrows)
        if (!btn.querySelector('svg')) {
          pageButtons.forEach(function (b) {
            b.classList.remove('active');
            b.removeAttribute('aria-current');
          });
          btn.classList.add('active');
          btn.setAttribute('aria-current', 'page');
        }
      });
    });

    /* ----------------------------------------------------------
       TRAP FOCUS INSIDE MODAL (ACCESSIBILITY)
    ---------------------------------------------------------- */
    modal.addEventListener('keydown', function (e) {
      if (e.key !== 'Tab') return;

      const focusable = modal.querySelectorAll(
        'button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'
      );
      const first = focusable[0];
      const last  = focusable[focusable.length - 1];

      if (e.shiftKey) {
        if (document.activeElement === first) {
          e.preventDefault();
          last.focus();
        }
      } else {
        if (document.activeElement === last) {
          e.preventDefault();
          first.focus();
        }
      }
    });
  </script>
</body>
</html>
