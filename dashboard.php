<!DOCTYPE html>
<html lang="en">
<head>
   <?php
    // Dynamically set the page title based on the current
    include 'partials/head.php';
?>
</head>
<body>

    <!-- ===================== SIDEBAR ===================== -->
    <aside class="sidebar" id="sidebar">

         <?php
    // Dynamically set the page title based on the current
    include 'partials/sidebar.php';
?>
    </aside>

    <!-- ===================== MAIN CONTENT ===================== -->
    <div class="main-wrapper" id="mainWrapper">

        <!-- ===== TOP HEADER ===== -->
        <header class="top-header">
               <?php
    // Dynamically set the page title based on the current
    include 'partials/topbar.php';
?>
        </header>

        <!-- ===== PAGE CONTENT ===== -->
        <main class="page-content">

            <!-- ============ STAT CARDS ============ -->
            <section class="stat-cards-grid">

                <!-- Card 1: Total Orders -->
                <div class="stat-card" data-color="blue">
                    <div class="stat-card-header">
                        <div class="stat-icon-wrap" style="background: #EFF6FF;">
                            <i class="fa-solid fa-bag-shopping" style="color: #3B82F6;"></i>
                        </div>
                        <span class="stat-trend up">
                            <i class="fa-solid fa-arrow-trend-up"></i> +12.5%
                        </span>
                    </div>
                    <div class="stat-card-body">
                        <h3 class="stat-value" data-target="8472">0</h3>
                        <p class="stat-label">Total Orders</p>
                    </div>
                    <div class="stat-card-footer">
                        <span class="stat-sub">vs last month: <strong>7,531</strong></span>
                    </div>
                    <div class="stat-sparkline blue"></div>
                </div>

                <!-- Card 2: Pending Shipments -->
                <div class="stat-card" data-color="amber">
                    <div class="stat-card-header">
                        <div class="stat-icon-wrap" style="background: #FFFBEB;">
                            <i class="fa-solid fa-clock-rotate-left" style="color: #F59E0B;"></i>
                        </div>
                        <span class="stat-trend down">
                            <i class="fa-solid fa-arrow-trend-down"></i> -3.2%
                        </span>
                    </div>
                    <div class="stat-card-body">
                        <h3 class="stat-value" data-target="342">0</h3>
                        <p class="stat-label">Pending Shipments</p>
                    </div>
                    <div class="stat-card-footer">
                        <span class="stat-sub">Requires attention: <strong>48</strong></span>
                    </div>
                    <div class="stat-sparkline amber"></div>
                </div>

                <!-- Card 3: Total Revenue (Blue Gradient - Highlighted) -->
                <div class="stat-card stat-card-gradient">
                    <div class="stat-card-header">
                        <div class="stat-icon-wrap" style="background: rgba(255,255,255,0.2);">
                            <i class="fa-solid fa-dollar-sign" style="color: #fff;"></i>
                        </div>
                        <span class="stat-trend up" style="background: rgba(255,255,255,0.2); color: #fff;">
                            <i class="fa-solid fa-arrow-trend-up"></i> +22.8%
                        </span>
                    </div>
                    <div class="stat-card-body">
                        <h3 class="stat-value" data-target="294750" data-prefix="$" data-format="currency">$0</h3>
                        <p class="stat-label" style="color: rgba(255,255,255,0.8);">Total Revenue</p>
                    </div>
                    <div class="stat-card-footer">
                        <span class="stat-sub" style="color: rgba(255,255,255,0.7);">MTD Target: <strong style="color:#fff;">$350,000</strong></span>
                    </div>
                    <div class="stat-progress-bar">
                        <div class="stat-progress-fill" style="width: 84.2%;"></div>
                    </div>
                </div>

                <!-- Card 4: Avg Fulfillment Time -->
                <div class="stat-card" data-color="green">
                    <div class="stat-card-header">
                        <div class="stat-icon-wrap" style="background: #F0FDF4;">
                            <i class="fa-solid fa-bolt" style="color: #22C55E;"></i>
                        </div>
                        <span class="stat-trend up">
                            <i class="fa-solid fa-arrow-trend-up"></i> +5.1%
                        </span>
                    </div>
                    <div class="stat-card-body">
                        <h3 class="stat-value" data-target="18" data-suffix="h">0h</h3>
                        <p class="stat-label">Avg Fulfillment Time</p>
                    </div>
                    <div class="stat-card-footer">
                        <span class="stat-sub">SLA Target: <strong>24h</strong></span>
                    </div>
                    <div class="stat-sparkline green"></div>
                </div>

            </section>

            <!-- ============ MAIN GRID (Table + Fulfillment) ============ -->
            <section class="main-grid">

                <!-- ===== RECENT ORDERS TABLE ===== -->
                <div class="card orders-card">
                    <div class="card-header">
                        <div>
                            <h2 class="card-title">Recent Orders</h2>
                            <p class="card-subtitle">Showing latest 8 orders across all platforms</p>
                        </div>
                        <div class="card-header-actions">
                            <!-- Filter Tabs -->
                            <div class="filter-tabs">
                                <button class="filter-tab active" data-filter="all">All</button>
                                <button class="filter-tab" data-filter="shipped">Shipped</button>
                                <button class="filter-tab" data-filter="processing">Processing</button>
                                <button class="filter-tab" data-filter="pending">Pending</button>
                            </div>
                            <a href="#" class="view-all-link">View All <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </div>

                    <!-- Orders Table -->
                    <div class="table-wrapper">
                        <table class="orders-table">
                            <thead>
                                <tr>
                                    <th><input type="checkbox" class="check-all" id="checkAll"></th>
                                    <th>Order ID <i class="fa-solid fa-sort sort-icon"></i></th>
                                    <th>Customer</th>
                                    <th>Platform</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Amount</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="ordersTableBody">
                                <!-- Rows injected by JS -->
                            </tbody>
                        </table>
                    </div>

                    <!-- Table Footer -->
                    <div class="table-footer">
                        <span class="table-count">Showing <strong>1–8</strong> of <strong>128</strong> orders</span>
                        <div class="pagination">
                            <button class="page-btn" disabled><i class="fa-solid fa-chevron-left"></i></button>
                            <button class="page-btn active">1</button>
                            <button class="page-btn">2</button>
                            <button class="page-btn">3</button>
                            <span class="page-dots">...</span>
                            <button class="page-btn">16</button>
                            <button class="page-btn"><i class="fa-solid fa-chevron-right"></i></button>
                        </div>
                    </div>
                </div>

                <!-- ===== RIGHT PANEL ===== -->
                <div class="right-panel">

                    <!-- Fulfillment Summary Card -->
                    <div class="card fulfillment-card">
                        <div class="card-header">
                            <div>
                                <h2 class="card-title">Fulfillment Summary</h2>
                                <p class="card-subtitle">June 2025 Overview</p>
                            </div>
                            <button class="icon-btn-sm"><i class="fa-solid fa-ellipsis-vertical"></i></button>
                        </div>

                        <!-- Circular Progress -->
                        <div class="circular-progress-wrap">
                            <div class="circular-progress" id="circularProgress">
                                <svg class="progress-ring" width="160" height="160" viewBox="0 0 160 160">
                                    <circle class="ring-bg" cx="80" cy="80" r="65" />
                                    <circle class="ring-fill" cx="80" cy="80" r="65" id="ringFill" />
                                </svg>
                                <div class="progress-center">
                                    <span class="progress-pct" id="progressPct">0%</span>
                                    <span class="progress-label">Completed</span>
                                </div>
                            </div>
                        </div>

                        <!-- Status Breakdown -->
                        <div class="status-breakdown">
                            <div class="breakdown-item">
                                <div class="breakdown-dot" style="background:#3B82F6;"></div>
                                <span class="breakdown-label">Shipped</span>
                                <div class="breakdown-bar-wrap">
                                    <div class="breakdown-bar" style="width:68%; background:#3B82F6;"></div>
                                </div>
                                <span class="breakdown-val">5,761</span>
                            </div>
                            <div class="breakdown-item">
                                <div class="breakdown-dot" style="background:#F59E0B;"></div>
                                <span class="breakdown-label">Processing</span>
                                <div class="breakdown-bar-wrap">
                                    <div class="breakdown-bar" style="width:22%; background:#F59E0B;"></div>
                                </div>
                                <span class="breakdown-val">1,864</span>
                            </div>
                            <div class="breakdown-item">
                                <div class="breakdown-dot" style="background:#EF4444;"></div>
                                <span class="breakdown-label">On Hold</span>
                                <div class="breakdown-bar-wrap">
                                    <div class="breakdown-bar" style="width:10%; background:#EF4444;"></div>
                                </div>
                                <span class="breakdown-val">847</span>
                            </div>
                            <div class="breakdown-item">
                                <div class="breakdown-dot" style="background:#22C55E;"></div>
                                <span class="breakdown-label">Delivered</span>
                                <div class="breakdown-bar-wrap">
                                    <div class="breakdown-bar" style="width:85%; background:#22C55E;"></div>
                                </div>
                                <span class="breakdown-val">7,201</span>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions Panel -->
                    <div class="card quick-actions-card">
                        <div class="card-header">
                            <div>
                                <h2 class="card-title">Quick Actions</h2>
                                <p class="card-subtitle">Common operations</p>
                            </div>
                        </div>
                        <div class="quick-actions-grid">
                            <button class="quick-action-btn" onclick="showToast('Syncing orders...', 'info')">
                                <span class="qa-icon" style="background:#EFF6FF; color:#3B82F6;">
                                    <i class="fa-solid fa-rotate"></i>
                                </span>
                                <span class="qa-label">Sync Orders</span>
                            </button>
                            <button class="quick-action-btn" onclick="openModal('createOrder')">
                                <span class="qa-icon" style="background:#F0FDF4; color:#22C55E;">
                                    <i class="fa-solid fa-plus"></i>
                                </span>
                                <span class="qa-label">Create Order</span>
                            </button>
                            <button class="quick-action-btn" onclick="showToast('Import wizard opened', 'success')">
                                <span class="qa-icon" style="background:#FFFBEB; color:#F59E0B;">
                                    <i class="fa-solid fa-file-import"></i>
                                </span>
                                <span class="qa-label">Import Orders</span>
                            </button>
                            <button class="quick-action-btn" onclick="showToast('Preparing bulk labels...', 'info')">
                                <span class="qa-icon" style="background:#FDF4FF; color:#A855F7;">
                                    <i class="fa-solid fa-print"></i>
                                </span>
                                <span class="qa-label">Bulk Print Labels</span>
                            </button>
                        </div>
                    </div>

                </div>
            </section>

            <!-- ============ ORDER AGING + PLATFORM BREAKDOWN ============ -->
            <section class="bottom-grid">

                <!-- Order Aging by Platform -->
                <div class="card aging-card">
                    <div class="card-header">
                        <div>
                            <h2 class="card-title">Order Aging by Platform</h2>
                            <p class="card-subtitle">Pending orders distributed by source</p>
                        </div>
                        <select class="select-sm">
                            <option>Last 30 Days</option>
                            <option>Last 7 Days</option>
                            <option>This Month</option>
                        </select>
                    </div>

                    <div class="platform-list">

                        <!-- Shopify -->
                        <div class="platform-row">
                            <div class="platform-info">
                                <div class="platform-logo shopify">
                                    <i class="fa-brands fa-shopify"></i>
                                </div>
                                <div>
                                    <span class="platform-name">Shopify</span>
                                    <span class="platform-orders">2,140 orders</span>
                                </div>
                            </div>
                            <div class="platform-bar-wrap">
                                <div class="platform-bar-track">
                                    <div class="platform-bar-fill shopify-bar" data-width="78"></div>
                                </div>
                                <span class="platform-pct">78%</span>
                            </div>
                            <div class="aging-tags">
                                <span class="aging-tag green">0-2d: 1,200</span>
                                <span class="aging-tag amber">3-7d: 640</span>
                                <span class="aging-tag red">7d+: 300</span>
                            </div>
                        </div>

                        <!-- WooCommerce -->
                        <div class="platform-row">
                            <div class="platform-info">
                                <div class="platform-logo woo">
                                    <i class="fa-brands fa-wordpress"></i>
                                </div>
                                <div>
                                    <span class="platform-name">WooCommerce</span>
                                    <span class="platform-orders">1,580 orders</span>
                                </div>
                            </div>
                            <div class="platform-bar-wrap">
                                <div class="platform-bar-track">
                                    <div class="platform-bar-fill woo-bar" data-width="58"></div>
                                </div>
                                <span class="platform-pct">58%</span>
                            </div>
                            <div class="aging-tags">
                                <span class="aging-tag green">0-2d: 820</span>
                                <span class="aging-tag amber">3-7d: 480</span>
                                <span class="aging-tag red">7d+: 280</span>
                            </div>
                        </div>

                        <!-- Daraz -->
                        <div class="platform-row">
                            <div class="platform-info">
                                <div class="platform-logo daraz">
                                    <i class="fa-solid fa-store"></i>
                                </div>
                                <div>
                                    <span class="platform-name">Daraz</span>
                                    <span class="platform-orders">980 orders</span>
                                </div>
                            </div>
                            <div class="platform-bar-wrap">
                                <div class="platform-bar-track">
                                    <div class="platform-bar-fill daraz-bar" data-width="36"></div>
                                </div>
                                <span class="platform-pct">36%</span>
                            </div>
                            <div class="aging-tags">
                                <span class="aging-tag green">0-2d: 520</span>
                                <span class="aging-tag amber">3-7d: 260</span>
                                <span class="aging-tag red">7d+: 200</span>
                            </div>
                        </div>

                        <!-- Manual Orders -->
                        <div class="platform-row">
                            <div class="platform-info">
                                <div class="platform-logo manual">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </div>
                                <div>
                                    <span class="platform-name">Manual Orders</span>
                                    <span class="platform-orders">420 orders</span>
                                </div>
                            </div>
                            <div class="platform-bar-wrap">
                                <div class="platform-bar-track">
                                    <div class="platform-bar-fill manual-bar" data-width="15"></div>
                                </div>
                                <span class="platform-pct">15%</span>
                            </div>
                            <div class="aging-tags">
                                <span class="aging-tag green">0-2d: 210</span>
                                <span class="aging-tag amber">3-7d: 130</span>
                                <span class="aging-tag red">7d+: 80</span>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Weekly Order Volume Mini Chart -->
                <div class="card mini-chart-card">
                    <div class="card-header">
                        <div>
                            <h2 class="card-title">Weekly Volume</h2>
                            <p class="card-subtitle">Orders per day (this week)</p>
                        </div>
                        <span class="trend-chip up"><i class="fa-solid fa-arrow-trend-up"></i> +8.4%</span>
                    </div>
                    <div class="bar-chart-wrap">
                        <div class="bar-chart" id="barChart">
                            <!-- Bars injected by JS -->
                        </div>
                        <div class="bar-labels" id="barLabels">
                            <!-- Labels injected by JS -->
                        </div>
                    </div>
                    <div class="chart-legend">
                        <span class="legend-item"><span class="legend-dot" style="background:#3B82F6;"></span> Orders</span>
                        <span class="legend-item"><span class="legend-dot" style="background:#22C55E;"></span> Fulfilled</span>
                    </div>
                </div>

            </section>

        </main>

        <!-- ===== FOOTER ===== -->
        <footer class="dashboard-footer">
            <span>© 2025 OMS Admin. All rights reserved.</span>
            <span>Version 3.2.1 &nbsp;|&nbsp; Last sync: <strong>2 min ago</strong></span>
        </footer>

    </div><!-- /main-wrapper -->

    <!-- ===================== TOAST NOTIFICATIONS ===================== -->
    <div class="toast-container" id="toastContainer"></div>

    <!-- ===================== OVERLAY ===================== -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- ===================== CREATE ORDER MODAL ===================== -->
    <div class="modal-overlay" id="modalOverlay">
        <div class="modal" id="createOrderModal">
            <div class="modal-header">
                <h3 class="modal-title"><i class="fa-solid fa-plus-circle"></i> Create New Order</h3>
                <button class="modal-close" onclick="closeModal()"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <div class="modal-body">
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Customer Name</label>
                        <input type="text" class="form-input" placeholder="Enter customer name">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email Address</label>
                        <input type="email" class="form-input" placeholder="customer@email.com">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Platform</label>
                        <select class="form-input">
                            <option>Shopify</option>
                            <option>WooCommerce</option>
                            <option>Daraz</option>
                            <option>Manual</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Order Amount ($)</label>
                        <input type="number" class="form-input" placeholder="0.00">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Shipping Address</label>
                    <textarea class="form-input form-textarea" placeholder="Full shipping address..."></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Priority</label>
                        <select class="form-input">
                            <option>Normal</option>
                            <option>High</option>
                            <option>Urgent</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Courier</label>
                        <select class="form-input">
                            <option>Auto-Assign</option>
                            <option>FedEx</option>
                            <option>UPS</option>
                            <option>DHL</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-ghost" onclick="closeModal()">Cancel</button>
                <button class="btn btn-primary" onclick="showToast('Order created successfully!', 'success'); closeModal();">
                    <i class="fa-solid fa-check"></i> Create Order
                </button>
            </div>
        </div>
    </div>

    <!-- Main Script -->
    <script src="script.js"></script>
</body>
</html>
