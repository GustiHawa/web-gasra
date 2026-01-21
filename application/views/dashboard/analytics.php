<style>
.analytics-page{background:#f8f9fa;padding:2rem}
.page-header{background:linear-gradient(135deg,#1e3a8a,#2563eb);border-radius:16px;padding:2rem;margin-bottom:2rem;color:white}
.page-header h1{margin:0;font-size:2rem;font-weight:700;display:flex;align-items:center;gap:1rem}
.page-header p{margin:0.5rem 0 0 0;opacity:0.9}
.analytics-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(500px,1fr));gap:2rem;margin-bottom:2rem}
.chart-card{background:white;border-radius:16px;padding:1.5rem;box-shadow:0 2px 12px rgba(0,0,0,0.08)}
.chart-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem;padding-bottom:1rem;border-bottom:2px solid #f1f5f9}
.chart-title{font-size:1.2rem;font-weight:700;color:#1e293b;margin:0}
.chart-subtitle{color:#64748b;font-size:0.85rem;margin-top:0.3rem}
.chart-filter{display:flex;gap:0.5rem}
.chart-filter select{padding:0.5rem 1rem;border:2px solid #e2e8f0;border-radius:8px;font-size:0.85rem}
.chart-container{position:relative;height:300px}
.customer-list{max-height:400px;overflow-y:auto}
.customer-item{padding:1rem;border-bottom:1px solid #f1f5f9;transition:all 0.2s}
.customer-item:hover{background:#f8fafc}
.customer-item:last-child{border-bottom:none}
.customer-rank{width:32px;height:32px;background:linear-gradient(135deg,#2563eb,#1e40af);color:white;border-radius:8px;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:0.9rem}
.customer-info{flex:1;margin-left:1rem}
.customer-name{font-weight:700;color:#1e293b;margin:0 0 0.3rem 0}
.customer-meta{color:#64748b;font-size:0.85rem}
.customer-stats{text-align:right}
.customer-revenue{font-size:1.3rem;font-weight:700;color:#059669;margin:0}
.customer-count{color:#64748b;font-size:0.85rem;margin-top:0.2rem}
.zone-badge{padding:0.4rem 0.8rem;border-radius:8px;font-size:0.8rem;font-weight:600;display:inline-block;margin-top:0.5rem}
.zone-badge.high{background:#d1fae5;color:#059669}
.zone-badge.medium{background:#fef3c7;color:#d97706}
.zone-badge.low{background:#dbeafe;color:#2563eb}
.metric-row{display:flex;justify-content:space-between;padding:0.75rem 0;border-bottom:1px solid #f1f5f9}
.metric-row:last-child{border-bottom:none}
.metric-label{color:#64748b;font-size:0.9rem}
.metric-value{font-weight:700;color:#1e293b;font-size:1rem}
@media(max-width:1200px){
.analytics-grid{grid-template-columns:1fr}
}
</style>

<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">
        <div class="container-fluid analytics-page">
    <!-- Page Header -->
    <div class="page-header">
        <h1>
            <i class="fas fa-chart-line"></i>
            Analytics & Reports
        </h1>
        <p>Comprehensive insights and performance metrics</p>
    </div>

    <!-- Revenue Chart Section -->
    <div class="analytics-grid">
        <!-- Monthly Revenue Chart -->
        <div class="chart-card" style="grid-column:span 2">
            <div class="chart-header">
                <div>
                    <h3 class="chart-title">Monthly Revenue & Profit</h3>
                    <p class="chart-subtitle">Revenue, Costs, and Net Profit trends</p>
                </div>
                <div class="chart-filter">
                    <select id="revenueYear">
                        <option value="2026">2026</option>
                        <option value="2025">2025</option>
                    </select>
                </div>
            </div>
            <div class="chart-container">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>

        <!-- Delivery Trend Chart -->
        <div class="chart-card">
            <div class="chart-header">
                <div>
                    <h3 class="chart-title">Delivery Trend</h3>
                    <p class="chart-subtitle">Last 7 days performance</p>
                </div>
            </div>
            <div class="chart-container">
                <canvas id="trendChart"></canvas>
            </div>
        </div>

        <!-- Zone Performance Chart -->
        <div class="chart-card">
            <div class="chart-header">
                <div>
                    <h3 class="chart-title">Zone Performance</h3>
                    <p class="chart-subtitle">Revenue by delivery zones</p>
                </div>
            </div>
            <div class="chart-container">
                <canvas id="zoneChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Top Customers & Metrics -->
    <div class="analytics-grid">
        <!-- Top Customers -->
        <div class="chart-card">
            <div class="chart-header">
                <div>
                    <h3 class="chart-title">Top Customers</h3>
                    <p class="chart-subtitle">By revenue this month</p>
                </div>
            </div>
            <div class="customer-list">
                <?php if(!empty($top_customers)): ?>
                    <?php foreach($top_customers as $index => $customer): ?>
                        <div class="customer-item" style="display:flex;align-items:center">
                            <div class="customer-rank"><?= $index + 1 ?></div>
                            <div class="customer-info">
                                <h4 class="customer-name"><?= $customer['nama_customer'] ?></h4>
                                <div class="customer-meta">
                                    <?= $customer['kode_customer'] ?> • 
                                    <?= $customer['total_transaksi'] ?> transactions • 
                                    <?= number_format($customer['total_sm3'], 2) ?> SM3
                                </div>
                            </div>
                            <div class="customer-stats">
                                <div class="customer-revenue">
                                    <?= format_rupiah_short($customer['total_revenue']) ?>
                                </div>
                                <div class="customer-count">
                                    Profit: <?= format_rupiah_short($customer['net_profit']) ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div style="text-align:center;padding:2rem;color:#94a3b8">
                        <i class="fas fa-users" style="font-size:2rem;margin-bottom:1rem;opacity:0.5"></i>
                        <p>No customer data available</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Performance Metrics -->
        <div class="chart-card">
            <div class="chart-header">
                <div>
                    <h3 class="chart-title">Zone Performance Details</h3>
                    <p class="chart-subtitle">Delivery zones breakdown</p>
                </div>
            </div>
            <div>
                <?php if(!empty($zone_performance)): ?>
                    <?php foreach($zone_performance as $zone): ?>
                        <div class="metric-row">
                            <div>
                                <div style="font-weight:700;color:#1e293b"><?= $zone['zone'] ?></div>
                                <div style="font-size:0.85rem;color:#64748b;margin-top:0.2rem">
                                    <?= $zone['total_deliveries'] ?> deliveries • 
                                    <?= number_format($zone['avg_distance'], 1) ?> km avg
                                </div>
                                <?php 
                                    $performance_class = 'high';
                                    if($zone['total_revenue'] < 5000000) $performance_class = 'low';
                                    elseif($zone['total_revenue'] < 10000000) $performance_class = 'medium';
                                ?>
                                <span class="zone-badge <?= $performance_class ?>">
                                    <?= strtoupper($performance_class) ?> REVENUE
                                </span>
                            </div>
                            <div style="text-align:right">
                                <div style="font-size:1.2rem;font-weight:700;color:#059669">
                                    <?= format_rupiah_short($zone['total_revenue']) ?>
                                </div>
                                <div style="font-size:0.85rem;color:#64748b;margin-top:0.2rem">
                                    Cost: <?= format_rupiah_short($zone['total_costs']) ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div style="text-align:center;padding:2rem;color:#94a3b8">
                        <p>No zone data available</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Prepare data from PHP
    <?php
    // Monthly Revenue Data
    $revenue_labels = [];
    $revenue_data = [];
    $cost_data = [];
    $profit_data = [];
    
    $months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    $revenue_by_month = [];
    
    if(!empty($monthly_revenue)) {
        foreach($monthly_revenue as $item) {
            $revenue_by_month[$item['bulan']] = [
                'revenue' => $item['revenue'],
                'costs' => $item['costs'],
                'profit' => $item['profit']
            ];
        }
    }
    
    for($i = 1; $i <= 12; $i++) {
        $revenue_labels[] = $months[$i-1];
        if(isset($revenue_by_month[$i])) {
            $revenue_data[] = round($revenue_by_month[$i]['revenue'] / 1000000, 2);
            $cost_data[] = round($revenue_by_month[$i]['costs'] / 1000000, 2);
            $profit_data[] = round($revenue_by_month[$i]['profit'] / 1000000, 2);
        } else {
            $revenue_data[] = 0;
            $cost_data[] = 0;
            $profit_data[] = 0;
        }
    }
    
    // Delivery Trend Data
    $trend_labels = [];
    $trend_data = [];
    $completed_data = [];
    
    if(!empty($delivery_trend)) {
        foreach($delivery_trend as $day) {
            $trend_labels[] = date('d M', strtotime($day['tanggal']));
            $trend_data[] = $day['total_deliveries'];
            $completed_data[] = $day['completed'];
        }
    }
    
    // Zone Performance Data
    $zone_labels = [];
    $zone_revenue = [];
    
    if(!empty($zone_performance)) {
        foreach($zone_performance as $zone) {
            $zone_labels[] = $zone['zone'];
            $zone_revenue[] = round($zone['total_revenue'] / 1000000, 2);
        }
    }
    ?>
    
    var revenueLabels = <?= json_encode($revenue_labels) ?>;
    var revenueData = <?= json_encode($revenue_data) ?>;
    var costData = <?= json_encode($cost_data) ?>;
    var profitData = <?= json_encode($profit_data) ?>;
    
    var trendLabels = <?= json_encode($trend_labels) ?>;
    var trendData = <?= json_encode($trend_data) ?>;
    var completedData = <?= json_encode($completed_data) ?>;
    
    var zoneLabels = <?= json_encode($zone_labels) ?>;
    var zoneRevenue = <?= json_encode($zone_revenue) ?>;
    
    // Revenue Chart
    var ctx1 = document.getElementById('revenueChart');
    if(ctx1) {
        new Chart(ctx1, {
            type: 'line',
            data: {
                labels: revenueLabels,
                datasets: [
                    {
                        label: 'Revenue',
                        data: revenueData,
                        borderColor: '#2563eb',
                        backgroundColor: 'rgba(37, 99, 235, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4
                    },
                    {
                        label: 'Costs',
                        data: costData,
                        borderColor: '#dc2626',
                        backgroundColor: 'rgba(220, 38, 38, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4
                    },
                    {
                        label: 'Profit',
                        data: profitData,
                        borderColor: '#059669',
                        backgroundColor: 'rgba(5, 150, 105, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            usePointStyle: true,
                            padding: 15
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.dataset.label + ': Rp ' + context.parsed.y.toFixed(2) + 'M';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + value + 'M';
                            }
                        }
                    }
                }
            }
        });
    }
    
    // Trend Chart
    var ctx2 = document.getElementById('trendChart');
    if(ctx2) {
        new Chart(ctx2, {
            type: 'bar',
            data: {
                labels: trendLabels,
                datasets: [
                    {
                        label: 'Total Deliveries',
                        data: trendData,
                        backgroundColor: 'rgba(37, 99, 235, 0.8)',
                        borderRadius: 6
                    },
                    {
                        label: 'Completed',
                        data: completedData,
                        backgroundColor: 'rgba(5, 150, 105, 0.8)',
                        borderRadius: 6
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }
    
    // Zone Chart
    var ctx3 = document.getElementById('zoneChart');
    if(ctx3) {
        new Chart(ctx3, {
            type: 'doughnut',
            data: {
                labels: zoneLabels,
                datasets: [{
                    data: zoneRevenue,
                    backgroundColor: [
                        '#2563eb',
                        '#059669',
                        '#d97706',
                        '#dc2626',
                        '#7c3aed',
                        '#0891b2'
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right'
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.label + ': Rp ' + context.parsed.toFixed(2) + 'M';
                            }
                        }
                    }
                }
            }
        });
    }
});
</script>
        </div>
    </div>
</div>
