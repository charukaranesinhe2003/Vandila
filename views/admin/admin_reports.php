<?php
$adminName = $_SESSION['user_name'] ?? 'Administrator';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <?php include __DIR__ . '/../partials/favicon.php'; ?>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Reports Dashboard - Vandila Admin</title>
    
    <!-- External Libraries -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    
    <!-- Vandila Base Styles -->
    <link rel="stylesheet" href="<?php echo htmlspecialchars(function_exists('vt_asset_url') ? vt_asset_url('assets/css/dashboard.css') : 'assets/css/dashboard.css'); ?>">
    
    <style>
        .report-tabs {
            display: flex;
            gap: 15px;
            overflow-x: auto;
            padding: 15px 5px;
            margin-bottom: 30px;
            border-bottom: none;
        }
        .report-tabs::-webkit-scrollbar { height: 0; }
        
        .tab-btn {
            background: rgba(204, 230, 255, 0.4);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.7);
            padding: 12px 25px;
            font-size: 0.95rem;
            font-weight: 600;
            color: #64748b;
            cursor: pointer;
            white-space: nowrap;
            border-radius: 12px;
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.05);
            transition: all 0.3s ease;
        }
        .tab-btn:hover { 
            color: #2962ff; 
            background: rgba(204, 230, 255, 0.7);
            transform: translateY(-2px);
        }
        .tab-btn.active {
            color: #2962ff;
            background: rgba(204, 230, 255, 0.8);
            border-bottom: 3px solid #2962ff;
        }
        
        .report-section { display: none; }
        .report-section.active { display: block; }
        
        .stats-banner {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }
        .stat-card {
            background: rgba(204, 230, 255, 0.4);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.7);
            border-radius: 16px;
            padding: 25px 20px;
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.05);
            text-align: center;
            transition: transform 0.2s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            background: rgba(204, 230, 255, 0.7);
            box-shadow: 0 12px 40px 0 rgba(31, 38, 135, 0.12);
        }
        .stat-card h4 { font-size: 0.85rem; color: #64748b; text-transform: uppercase; margin-bottom: 12px; font-weight: 600; }
        .stat-card p { font-size: 2.2rem; font-weight: 700; color: #2962ff; margin: 0; }
        
        @media (max-width: 768px) {
            .stats-banner { grid-template-columns: repeat(2, 1fr); gap: 15px; }
            .stat-card { padding: 15px 10px; }
            .stat-card h4 { font-size: 0.75rem; margin-bottom: 8px; }
            .stat-card p { font-size: 1.6rem; }
        }
        
        .chart-container {
            background: rgba(204, 230, 255, 0.4);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.7);
            border-radius: 16px;
            padding: 25px;
            margin-bottom: 30px;
            position: relative;
            min-height: 350px;
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.05);
        }
        
        .controls-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(204, 230, 255, 0.4);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.7);
            padding: 20px;
            border-radius: 16px;
            margin-bottom: 30px;
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.05);
        }
        
        .form-select {
            background-color: rgba(255, 255, 255, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.7);
            border-radius: 12px;
            color: #1e293b;
        }
        .form-select:focus { 
            background-color: rgba(255, 255, 255, 0.8);
            border-color: #2962ff;
            box-shadow: none;
        }
        
        .btn-primary {
            background: #2962ff;
            color: white;
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(41, 98, 255, 0.3);
            font-weight: 600;
            transition: all 0.2s;
            padding: 10px 20px;
        }
        .btn-primary:hover, .btn-primary:active {
            background: #1e4bd8;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(41, 98, 255, 0.4);
        }
        
        .spinner-overlay {
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(255, 255, 255, 0.6);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10;
            border-radius: 16px;
            backdrop-filter: blur(5px);
        }
        
        table.report-table { width: 100%; border-collapse: collapse; font-size: 0.85rem; }
        table.report-table th, table.report-table td { padding: 15px; text-align: left; border-bottom: 1px solid rgba(226, 232, 240, 0.4); }
        table.report-table th { font-weight: 600; color: #64748b; background: rgba(255, 255, 255, 0.3); }
        
        h2, h3, h5, .breadcrumb, .user-name { color: #1e293b !important; }
        .text-primary { color: #2962ff !important; }
    </style>
</head>
<body>

<div class="dashboard-layout">
    <?php include __DIR__ . '/../partials/admin_sidebar.php'; ?>

    <div class="main-area">
        <header class="topbar">
            <div class="topbar-left">
                <button class="menu-toggle"><i class="fas fa-bars"></i></button>
                <div class="breadcrumb">
                    <i class="fas fa-home"></i> Admin Dashboard / <span>System Reports</span>
                </div>
            </div>
            <div class="topbar-right">
                <a href="profile.php" class="user-profile" style="text-decoration: none; color: inherit;">
                    <div class="user-avatar">
                        <?php 
                        $profilePhoto = $_SESSION['profile_photo'] ?? '';
                        $avatarUrl = $profilePhoto ? $profilePhoto : 'https://ui-avatars.com/api/?name=' . urlencode($adminName) . '&background=0b2559&color=fff';
                        ?>
                        <img src="<?php echo htmlspecialchars($avatarUrl); ?>" alt="Avatar" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
                    </div>
                    <div class="user-info">
                        <span class="user-name"><?php echo htmlspecialchars($adminName); ?></span>
                        <span class="user-id">Administrator</span>
                    </div>
                </a>
            </div>
        </header>

        <main class="dashboard-content">
            <div class="content-wrapper">
                
                <div class="page-header">
                    <div class="page-title">
                        <h2>System Report Dashboard</h2>
                        <p>Real-time analytics and detailed system reporting.</p>
                    </div>
                </div>

                <!-- Global Controls -->
                <div class="controls-bar">
                    <div class="d-flex align-items-center gap-3">
                        <label class="fw-bold mb-0">Date Range:</label>
                        <select id="globalDateFilter" class="form-select w-auto" onchange="triggerUpdate()">
                            <option value="7">Last 7 Days</option>
                            <option value="30" selected>Last 30 Days</option>
                            <option value="90">Last 90 Days</option>
                            <option value="365">Last 1 Year</option>
                        </select>
                    </div>
                    <div>
                        <button class="btn btn-primary" onclick="downloadPDF()"><i class="fas fa-file-pdf"></i> Download Active Report PDF</button>
                    </div>
                </div>

                <!-- Live Stats Banner -->
                <div class="stats-banner" id="statsBanner">
                    <div class="stat-card"><h4>Total Users</h4><p id="statUsers">--</p></div>
                    <div class="stat-card"><h4>Total Revenue</h4><p id="statRevenue">--</p></div>
                    <div class="stat-card"><h4>Error Rate (24h)</h4><p id="statError">--</p></div>
                    <div class="stat-card"><h4>Avg API Time</h4><p id="statApi">--</p></div>
                    <div class="stat-card"><h4>Uptime</h4><p id="statUptime">--</p></div>
                </div>

                <!-- Tabs -->
                <div class="report-tabs">
                    <button class="tab-btn active" onclick="switchTab(1)">User Growth</button>
                    <button class="tab-btn" onclick="switchTab(2)">Revenue & Transactions</button>
                    <button class="tab-btn" onclick="switchTab(3)">System Errors</button>
                    <button class="tab-btn" onclick="switchTab(4)">API Performance</button>
                    <button class="tab-btn" onclick="switchTab(5)">Server Resources</button>
                    <button class="tab-btn" onclick="switchTab(6)">Support Tickets</button>
                    <button class="tab-btn" onclick="switchTab(7)">Roles & Permissions</button>
                    <button class="tab-btn" onclick="switchTab(8)">Transaction Status</button>
                    <button class="tab-btn" onclick="switchTab(9)">Health & Uptime</button>
                    <button class="tab-btn" onclick="switchTab(10)">Custom Query</button>
                </div>

                <!-- REPORT SECTIONS -->
                <div id="pdfCaptureArea" style="background: transparent; padding: 10px; border-radius: 16px;">
                    <!-- 1. User Growth -->
                    <div id="report-1" class="report-section active">
                        <h3 class="mb-4 text-primary"><i class="fas fa-users"></i> User Growth & Activity</h3>
                        <div class="row">
                            <div class="col-lg-8">
                                <div class="chart-container"><canvas id="chart1"></canvas></div>
                            </div>
                            <div class="col-lg-4">
                                <div class="chart-container" style="overflow-y: auto;">
                                    <h5 class="mb-3">Top Active Users</h5>
                                    <table class="report-table" id="table1">
                                        <thead><tr><th>User</th><th>Logins</th></tr></thead>
                                        <tbody></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 2. Revenue -->
                    <div id="report-2" class="report-section">
                        <h3 class="mb-4 text-primary"><i class="fas fa-dollar-sign"></i> Revenue & Transactions</h3>
                        <div class="row">
                            <div class="col-lg-8"><div class="chart-container"><canvas id="chart2a"></canvas></div></div>
                            <div class="col-lg-4"><div class="chart-container"><canvas id="chart2b"></canvas></div></div>
                        </div>
                    </div>

                    <!-- 3. System Errors -->
                    <div id="report-3" class="report-section">
                        <h3 class="mb-4 text-primary"><i class="fas fa-bug"></i> System Error & Log Analysis</h3>
                        <div class="row">
                            <div class="col-lg-12"><div class="chart-container"><canvas id="chart3"></canvas></div></div>
                            <div class="col-lg-12">
                                <div class="chart-container">
                                    <h5 class="mb-3">Latest Critical Errors</h5>
                                    <table class="report-table" id="table3">
                                        <thead><tr><th>Time</th><th>Module</th><th>Message</th></tr></thead>
                                        <tbody></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 4. API Performance -->
                    <div id="report-4" class="report-section">
                        <h3 class="mb-4 text-primary"><i class="fas fa-network-wired"></i> API Performance & Usage</h3>
                        <div class="row">
                            <div class="col-lg-6"><div class="chart-container"><canvas id="chart4a"></canvas></div></div>
                            <div class="col-lg-6"><div class="chart-container"><canvas id="chart4b"></canvas></div></div>
                        </div>
                    </div>

                    <!-- 5. Server Resources -->
                    <div id="report-5" class="report-section">
                        <h3 class="mb-4 text-primary"><i class="fas fa-server"></i> Server Resource Utilisation</h3>
                        <div class="row">
                            <div class="col-lg-12"><div class="chart-container"><canvas id="chart5a"></canvas></div></div>
                            <div class="col-lg-4"><div class="chart-container"><canvas id="chart5b"></canvas></div></div>
                            <div class="col-lg-4"><div class="chart-container"><canvas id="chart5c"></canvas></div></div>
                            <div class="col-lg-4"><div class="chart-container"><canvas id="chart5d"></canvas></div></div>
                        </div>
                    </div>

                    <!-- 6. Support Tickets -->
                    <div id="report-6" class="report-section">
                        <h3 class="mb-4 text-primary"><i class="fas fa-ticket-alt"></i> Support Ticket Analytics</h3>
                        <div class="row">
                            <div class="col-lg-6"><div class="chart-container"><canvas id="chart6a"></canvas></div></div>
                            <div class="col-lg-6"><div class="chart-container"><canvas id="chart6b"></canvas></div></div>
                        </div>
                    </div>

                    <!-- 7. Roles & Permissions -->
                    <div id="report-7" class="report-section">
                        <h3 class="mb-4 text-primary"><i class="fas fa-user-shield"></i> User Role Distribution</h3>
                        <div class="row">
                            <div class="col-lg-6"><div class="chart-container"><canvas id="chart7"></canvas></div></div>
                            <div class="col-lg-6">
                                <div class="chart-container">
                                    <h5 class="mb-3">Role Matrix</h5>
                                    <table class="report-table" id="table7">
                                        <thead><tr><th>Role</th><th>Active</th><th>Inactive</th></tr></thead>
                                        <tbody></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 8. Transaction Status -->
                    <div id="report-8" class="report-section">
                        <h3 class="mb-4 text-primary"><i class="fas fa-exchange-alt"></i> Transaction Status Overview</h3>
                        <div class="row">
                            <div class="col-lg-5"><div class="chart-container"><canvas id="chart8a"></canvas></div></div>
                            <div class="col-lg-7"><div class="chart-container"><canvas id="chart8b"></canvas></div></div>
                        </div>
                    </div>

                    <!-- 9. Health & Uptime -->
                    <div id="report-9" class="report-section">
                        <h3 class="mb-4 text-primary"><i class="fas fa-heartbeat"></i> System Health & Uptime</h3>
                        <div class="row">
                            <div class="col-lg-6"><div class="chart-container"><canvas id="chart9a"></canvas></div></div>
                            <div class="col-lg-6"><div class="chart-container"><canvas id="chart9b"></canvas></div></div>
                        </div>
                    </div>

                    <!-- 10. Custom Query -->
                    <div id="report-10" class="report-section">
                        <h3 class="mb-4 text-primary"><i class="fas fa-database"></i> Custom Query Builder</h3>
                        <div class="chart-container">
                            <div class="row mb-4">
                                <div class="col-md-4">
                                    <label>Select Table</label>
                                    <select class="form-select" id="cqTable">
                                        <option value="users">Users</option>
                                        <option value="transactions">Transactions</option>
                                        <option value="tickets">Tickets</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label>Metric</label>
                                    <select class="form-select" id="cqMetric">
                                        <option value="count">Count Over Time</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label>&nbsp;</label>
                                    <button class="btn btn-primary d-block w-100" onclick="runCustomQuery()">Run Query</button>
                                </div>
                            </div>
                            <div style="height: 300px;"><canvas id="chart10"></canvas></div>
                        </div>
                    </div>
                </div>

            </div>
        </main>
    </div>
</div>

<script>
// --- 1. MOCK DATA GENERATOR ---
const mockData = {
    users: [], transactions: [], system_logs: [], api_usage: [], server_metrics: [], tickets: []
};

function generateMockData() {
    const now = new Date();
    // 500 users
    for(let i=1; i<=500; i++) {
        const created = new Date(now.getTime() - Math.random() * 365 * 24 * 60 * 60 * 1000);
        mockData.users.push({
            id: i,
            name: `User ${i}`,
            role: Math.random() > 0.8 ? 'Admin' : 'Client',
            created_at: created,
            last_login: new Date(created.getTime() + Math.random() * 30 * 24 * 60 * 60 * 1000),
            status: Math.random() > 0.1 ? 'active' : 'inactive',
            logins: Math.floor(Math.random() * 100)
        });
    }

    // 1000 transactions
    for(let i=1; i<=1000; i++) {
        mockData.transactions.push({
            id: i,
            amount: Math.floor(Math.random() * 500) + 50,
            type: Math.random() > 0.1 ? 'purchase' : 'refund',
            status: Math.random() > 0.8 ? (Math.random() > 0.5 ? 'failed' : 'pending') : 'completed',
            payment_method: ['Credit Card', 'PayPal', 'Stripe', 'Bank Transfer'][Math.floor(Math.random()*4)],
            created_at: new Date(now.getTime() - Math.random() * 365 * 24 * 60 * 60 * 1000)
        });
    }

    // 200 logs
    for(let i=1; i<=200; i++) {
        const r = Math.random();
        mockData.system_logs.push({
            id: i,
            level: r > 0.9 ? 'error' : (r > 0.7 ? 'warn' : 'info'),
            module: ['Auth', 'Database', 'PaymentGate', 'API'][Math.floor(Math.random()*4)],
            message: `System log entry ${i}`,
            timestamp: new Date(now.getTime() - Math.random() * 30 * 24 * 60 * 60 * 1000)
        });
    }

    // API usage (last 7 days)
    for(let i=1; i<=1000; i++) {
        mockData.api_usage.push({
            endpoint: ['/api/login', '/api/tours', '/api/book', '/api/users'][Math.floor(Math.random()*4)],
            response_time_ms: Math.floor(Math.random() * 400) + 50,
            status_code: Math.random() > 0.95 ? 500 : (Math.random() > 0.9 ? 404 : 200),
            timestamp: new Date(now.getTime() - Math.random() * 7 * 24 * 60 * 60 * 1000)
        });
    }

    // Server metrics (last 24 hours, hourly)
    for(let i=0; i<24; i++) {
        mockData.server_metrics.push({
            cpu_percent: 20 + Math.random() * 60,
            memory_percent: 40 + Math.random() * 40,
            disk_usage_percent: 60 + Math.random() * 5,
            network_mbps: Math.random() * 100,
            timestamp: new Date(now.getTime() - i * 60 * 60 * 1000)
        });
    }

    // Tickets
    for(let i=1; i<=150; i++) {
        mockData.tickets.push({
            id: i,
            priority: ['Low', 'Medium', 'High'][Math.floor(Math.random()*3)],
            status: Math.random() > 0.6 ? 'open' : 'closed',
            created_at: new Date(now.getTime() - Math.random() * 90 * 24 * 60 * 60 * 1000)
        });
    }
}
generateMockData();

// --- 2. CHART HELPER INSTANCES ---
const charts = {};
let activeTab = 1;

function switchTab(tabId) {
    document.querySelectorAll('.report-section').forEach(el => el.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(el => el.classList.remove('active'));
    
    document.getElementById(`report-${tabId}`).classList.add('active');
    document.querySelectorAll('.tab-btn')[tabId-1].classList.add('active');
    activeTab = tabId;
    
    setTimeout(() => {
        // Resize charts to fix display bug when rendering in hidden divs
        Object.values(charts).forEach(chart => { if (chart) chart.resize(); });
    }, 100);
}

// Data Filter Helper
function filterByDays(dataArray, dateKey, days) {
    const cutoff = new Date();
    cutoff.setDate(cutoff.getDate() - days);
    return dataArray.filter(item => item[dateKey] >= cutoff);
}

function groupByDay(dataArray, dateKey) {
    const groups = {};
    dataArray.forEach(item => {
        const d = item[dateKey].toISOString().split('T')[0];
        groups[d] = (groups[d] || 0) + 1;
    });
    return { keys: Object.keys(groups).sort(), values: Object.keys(groups).sort().map(k => groups[k]) };
}

// --- 3. RENDER REPORTS ---
function renderReports() {
    const days = parseInt(document.getElementById('globalDateFilter').value);
    
    // Banner Stats
    const fUsers = filterByDays(mockData.users, 'created_at', days);
    const fTrans = filterByDays(mockData.transactions, 'created_at', days);
    const fLogs = filterByDays(mockData.system_logs, 'timestamp', 1);
    
    document.getElementById('statUsers').innerText = fUsers.length;
    document.getElementById('statRevenue').innerText = '$' + fTrans.filter(t => t.type==='purchase' && t.status==='completed').reduce((sum, t) => sum + t.amount, 0).toLocaleString();
    const errs = fLogs.filter(l => l.level === 'error').length;
    document.getElementById('statError').innerText = errs > 0 ? ((errs/fLogs.length)*100).toFixed(1)+'%' : '0%';
    document.getElementById('statApi').innerText = Math.floor(mockData.api_usage.reduce((sum, a) => sum + a.response_time_ms, 0) / mockData.api_usage.length) + 'ms';
    document.getElementById('statUptime').innerText = '99.9%';

    // Common Chart options
    const lineOpts = { responsive: true, maintainAspectRatio: false };
    const axisOpts = { 
        responsive: true, maintainAspectRatio: false, 
        scales: { x: { ticks: { maxRotation: 45, minRotation: 45, maxTicksLimit: 7 } } } 
    };

    // Destroy old charts
    Object.keys(charts).forEach(k => { if(charts[k]) charts[k].destroy(); });

    // Report 1: Users
    const uGrowth = groupByDay(fUsers, 'created_at');
    charts.chart1 = new Chart(document.getElementById('chart1'), {
        type: 'line', data: { labels: uGrowth.keys, datasets: [{ label: 'New Users', data: uGrowth.values, borderColor: '#2563eb', tension: 0.3 }] }, options: axisOpts
    });
    
    const topUsers = [...mockData.users].sort((a,b) => b.logins - a.logins).slice(0, 5);
    document.querySelector('#table1 tbody').innerHTML = topUsers.map(u => `<tr><td>${u.name}</td><td>${u.logins}</td></tr>`).join('');

    // Report 2: Revenue
    const revByDay = {};
    fTrans.filter(t => t.type==='purchase' && t.status==='completed').forEach(t => {
        const d = t.created_at.toISOString().split('T')[0];
        revByDay[d] = (revByDay[d] || 0) + t.amount;
    });
    const pMethods = {};
    fTrans.forEach(t => { pMethods[t.payment_method] = (pMethods[t.payment_method] || 0) + 1; });
    
    charts.chart2a = new Chart(document.getElementById('chart2a'), {
        type: 'bar', data: { labels: Object.keys(revByDay).sort(), datasets: [{ label: 'Revenue (LKR)', data: Object.keys(revByDay).sort().map(k => revByDay[k]), backgroundColor: '#10b981' }] }, options: axisOpts
    });
    charts.chart2b = new Chart(document.getElementById('chart2b'), {
        type: 'doughnut', data: { labels: Object.keys(pMethods), datasets: [{ data: Object.values(pMethods), backgroundColor: ['#3b82f6', '#10b981', '#f59e0b', '#6366f1'] }] }, options: lineOpts
    });

    // Report 3: Errors
    const fErr = filterByDays(mockData.system_logs, 'timestamp', days);
    const modErrs = {};
    fErr.forEach(l => { if(!modErrs[l.module]) modErrs[l.module]={error:0, warn:0, info:0}; modErrs[l.module][l.level]++; });
    
    charts.chart3 = new Chart(document.getElementById('chart3'), {
        type: 'bar', data: { 
            labels: Object.keys(modErrs), 
            datasets: [
                { label: 'Error', data: Object.keys(modErrs).map(k => modErrs[k].error), backgroundColor: '#ef4444' },
                { label: 'Warning', data: Object.keys(modErrs).map(k => modErrs[k].warn), backgroundColor: '#f59e0b' }
            ] 
        }, options: { responsive: true, maintainAspectRatio: false, scales: { x: { stacked: true, ticks: { maxTicksLimit: 7 } }, y: { stacked: true } } }
    });
    const latestErrs = fErr.filter(l => l.level==='error').sort((a,b) => b.timestamp - a.timestamp).slice(0, 5);
    document.querySelector('#table3 tbody').innerHTML = latestErrs.map(l => `<tr><td>${l.timestamp.toLocaleDateString()}</td><td>${l.module}</td><td>${l.message}</td></tr>`).join('');

    // Report 4: API
    const endPts = {};
    filterByDays(mockData.api_usage, 'timestamp', days).forEach(a => {
        if(!endPts[a.endpoint]) endPts[a.endpoint] = { sum:0, count:0 };
        endPts[a.endpoint].sum += a.response_time_ms;
        endPts[a.endpoint].count++;
    });
    charts.chart4a = new Chart(document.getElementById('chart4a'), {
        type: 'bar', data: { labels: Object.keys(endPts), datasets: [{ label: 'Avg Resp Time (ms)', data: Object.keys(endPts).map(k => endPts[k].sum/endPts[k].count), backgroundColor: '#6366f1' }] }, options: axisOpts
    });
    
    const apiCodes = { '200': 0, '404': 0, '500': 0 };
    filterByDays(mockData.api_usage, 'timestamp', days).forEach(a => { if(apiCodes[a.status_code]!==undefined) apiCodes[a.status_code]++; });
    charts.chart4b = new Chart(document.getElementById('chart4b'), {
        type: 'pie', data: { labels: Object.keys(apiCodes), datasets: [{ data: Object.values(apiCodes), backgroundColor: ['#10b981', '#f59e0b', '#ef4444'] }] }, options: lineOpts
    });

    // Report 5: Server
    const recentServ = [...mockData.server_metrics].reverse();
    charts.chart5a = new Chart(document.getElementById('chart5a'), {
        type: 'line', data: { 
            labels: recentServ.map(s => s.timestamp.getHours()+':00'),
            datasets: [
                { label: 'CPU %', data: recentServ.map(s => s.cpu_percent), borderColor: '#ef4444', tension: 0.2 },
                { label: 'Memory %', data: recentServ.map(s => s.memory_percent), borderColor: '#3b82f6', tension: 0.2 }
            ]
        }, options: axisOpts
    });
    
    const curr = recentServ[recentServ.length-1];
    const gaugeOpts = { responsive: true, maintainAspectRatio: false, circumference: 180, rotation: 270 };
    charts.chart5b = new Chart(document.getElementById('chart5b'), { type: 'doughnut', data: { labels: ['CPU', 'Free'], datasets: [{ data: [curr.cpu_percent, 100-curr.cpu_percent], backgroundColor: ['#ef4444', '#e2e8f0'] }] }, options: gaugeOpts });
    charts.chart5c = new Chart(document.getElementById('chart5c'), { type: 'doughnut', data: { labels: ['RAM', 'Free'], datasets: [{ data: [curr.memory_percent, 100-curr.memory_percent], backgroundColor: ['#3b82f6', '#e2e8f0'] }] }, options: gaugeOpts });
    charts.chart5d = new Chart(document.getElementById('chart5d'), { type: 'doughnut', data: { labels: ['Disk', 'Free'], datasets: [{ data: [curr.disk_usage_percent, 100-curr.disk_usage_percent], backgroundColor: ['#10b981', '#e2e8f0'] }] }, options: gaugeOpts });

    // Report 6: Tickets
    const fTix = filterByDays(mockData.tickets, 'created_at', days);
    const prio = {}; fTix.forEach(t => { prio[t.priority] = (prio[t.priority] || 0) + 1; });
    charts.chart6a = new Chart(document.getElementById('chart6a'), { type: 'pie', data: { labels: Object.keys(prio), datasets: [{ data: Object.values(prio), backgroundColor: ['#10b981', '#f59e0b', '#ef4444'] }] }, options: lineOpts });
    
    const tixDay = groupByDay(fTix, 'created_at');
    charts.chart6b = new Chart(document.getElementById('chart6b'), { type: 'bar', data: { labels: tixDay.keys, datasets: [{ label: 'Tickets Created', data: tixDay.values, backgroundColor: '#8b5cf6' }] }, options: lineOpts });

    // Report 7: Roles
    const roles = { 'Admin': 0, 'Client': 0 };
    mockData.users.forEach(u => roles[u.role]++);
    charts.chart7 = new Chart(document.getElementById('chart7'), { type: 'doughnut', data: { labels: Object.keys(roles), datasets: [{ data: Object.values(roles), backgroundColor: ['#f43f5e', '#0ea5e9'] }] }, options: lineOpts });
    
    document.querySelector('#table7 tbody').innerHTML = Object.keys(roles).map(r => {
        const acts = mockData.users.filter(u => u.role===r && u.status==='active').length;
        const inacts = mockData.users.filter(u => u.role===r && u.status==='inactive').length;
        return `<tr><td>${r}</td><td>${acts}</td><td>${inacts}</td></tr>`;
    }).join('');

    // Report 8: Trans Status
    const statCounts = { completed: 0, pending: 0, failed: 0 };
    fTrans.forEach(t => statCounts[t.status]++);
    charts.chart8a = new Chart(document.getElementById('chart8a'), { type: 'pie', data: { labels: Object.keys(statCounts), datasets: [{ data: Object.values(statCounts), backgroundColor: ['#10b981', '#f59e0b', '#ef4444'] }] }, options: lineOpts });
    
    const failedTrans = groupByDay(fTrans.filter(t => t.status === 'failed'), 'created_at');
    charts.chart8b = new Chart(document.getElementById('chart8b'), { type: 'line', data: { labels: failedTrans.keys, datasets: [{ label: 'Failed Transactions', data: failedTrans.values, borderColor: '#ef4444' }] }, options: lineOpts });

    // Report 9: Health Radar
    charts.chart9a = new Chart(document.getElementById('chart9a'), {
        type: 'radar', data: {
            labels: ['API Health', 'DB Latency', 'CPU Stable', 'Memory Free', 'Error Rate'],
            datasets: [{ label: 'System Health Score', data: [95, 88, curr.cpu_percent<80?90:40, curr.memory_percent<80?90:30, errs<10?95:50], backgroundColor: 'rgba(16, 185, 129, 0.2)', borderColor: '#10b981' }]
        }, options: lineOpts
    });
    
    const upDays = [99.9, 100, 99.5, 100, 100, 99.8, 100];
    charts.chart9b = new Chart(document.getElementById('chart9b'), { type: 'bar', data: { labels: ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'], datasets: [{ label: 'Uptime %', data: upDays, backgroundColor: '#3b82f6' }] }, options: lineOpts });
}

function triggerUpdate() {
    // Show spinner overlay visually on active chart
    const activeSection = document.querySelector('.report-section.active');
    const overlay = document.createElement('div');
    overlay.className = 'spinner-overlay';
    overlay.innerHTML = '<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>';
    activeSection.appendChild(overlay);
    
    setTimeout(() => {
        renderReports();
        overlay.remove();
    }, 500);
}

function runCustomQuery() {
    const table = document.getElementById('cqTable').value;
    const data = mockData[table];
    const dateField = table === 'users' ? 'created_at' : (table === 'system_logs' || table === 'api_usage' || table === 'server_metrics' ? 'timestamp' : 'created_at');
    
    const grouped = groupByDay(data, dateField);
    
    if(charts.chart10) charts.chart10.destroy();
    charts.chart10 = new Chart(document.getElementById('chart10'), {
        type: 'line', data: { labels: grouped.keys, datasets: [{ label: `${table} Count`, data: grouped.values, borderColor: '#8b5cf6', fill: true, backgroundColor: 'rgba(139, 92, 246, 0.1)' }] }, options: { responsive: true, maintainAspectRatio: false }
    });
}

async function downloadPDF() {
    const { jsPDF } = window.jspdf;
    const captureArea = document.getElementById('pdfCaptureArea');
    
    const btn = document.querySelector('button[onclick="downloadPDF()"]');
    const originalText = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Generating PDF...';
    btn.disabled = true;
    
    try {
        const canvas = await html2canvas(captureArea, { scale: 2 });
        const imgData = canvas.toDataURL('image/png');
        const pdf = new jsPDF('p', 'mm', 'a4');
        
        const pdfWidth = pdf.internal.pageSize.getWidth();
        const pdfHeight = (canvas.height * pdfWidth) / canvas.width;
        
        pdf.setFontSize(18);
        pdf.text('System Report Dashboard', 14, 22);
        pdf.setFontSize(11);
        pdf.text(`Generated on: ${new Date().toLocaleString()}`, 14, 30);
        
        pdf.addImage(imgData, 'PNG', 10, 40, pdfWidth - 20, pdfHeight - 20);
        pdf.save(`System-Report-${new Date().toISOString().slice(0,10)}.pdf`);
    } catch(e) {
        alert("Error generating PDF");
        console.error(e);
    }
    
    btn.innerHTML = originalText;
    btn.disabled = false;
}

// Initial Render
setTimeout(() => { renderReports(); }, 100);

</script>
</body>
</html>
