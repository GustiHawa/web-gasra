<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">
        <!-- Header dengan background biru -->
        <div class="container-fluid" style="background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%); min-height: 160px; margin: -1.5rem -1.5rem 0 -1.5rem; position: relative;">
            <div style="padding: 2rem 3rem 5rem 3rem;">
                <!-- Page Title -->
                <div class="d-sm-flex align-items-center justify-content-between">
                    <div style="padding-top: 0.5rem;">
                        <h1 class="page-title mb-0" style="color: white; font-weight: 700; font-size: 1.8rem;">Dashboard</h1>
                        <p class="mb-0 mt-1" style="color: rgba(255,255,255,0.9); font-size: 0.95rem;">Selamat datang, administrator</p>
                    </div>
                    <div style="padding-top: 0.5rem;">
                        <a href="<?= base_url('craddle-v2/create') ?>" class="btn btn-light shadow-sm" style="font-weight: 600; border-radius: 10px; padding: 10px 24px; font-size: 0.9rem;">
                            <i class="fas fa-plus"></i> transaksi baru
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="container-fluid px-4" style="margin-top: -4.5rem; position: relative; z-index: 10;">
            <!-- Statistics Cards - Premium Style -->
            <div class="row mb-4">
                <!-- Card 1 - Transaksi Hari Ini -->
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="premium-stats-card">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <div class="stats-number-large">
                                    <?= isset($stats['total_transaksi_today']) ? number_format($stats['total_transaksi_today']) : '0' ?>
                                </div>
                                <div class="stats-label-small">Transaksi Hari Ini</div>
                            </div>
                            <div class="premium-icon-circle" style="background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);">
                                <i class="fas fa-check-circle"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 2 - Pendapatan Hari Ini -->
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="premium-stats-card">
                        <div class="d-flex align-items-center justify-content-between">
                            <div style="flex: 1; min-width: 0;">
                                <div class="stats-number-large" style="font-size: 1.5rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                    <?php 
                                    $pendapatan = isset($stats['total_pendapatan_today']) ? $stats['total_pendapatan_today'] : 0;
                                    echo 'Rp ' . number_format($pendapatan, 0, ',', '.');
                                    ?>
                                </div>
                                <div class="stats-label-small">Pendapatan Hari Ini</div>
                            </div>
                            <div class="premium-icon-circle" style="background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);">
                                <i class="fas fa-money-bill-wave"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 3 - SM3 Hari Ini -->
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="premium-stats-card">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <div class="stats-number-large">
                                    <?= isset($stats['total_sm3_today']) ? number_format($stats['total_sm3_today'], 2, ',', '.') : '0' ?>
                                </div>
                                <div class="stats-label-small">SM3 Hari Ini</div>
                            </div>
                            <div class="premium-icon-circle" style="background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);">
                                <i class="fas fa-cube"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 4 - Transaksi Bulan Ini -->
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="premium-stats-card">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <div class="stats-number-large">
                                    <?= isset($stats['total_transaksi_month']) ? number_format($stats['total_transaksi_month']) : '0' ?>
                                </div>
                                <div class="stats-label-small">Transaksi Bulan Ini</div>
                            </div>
                            <div class="premium-icon-circle" style="background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);">
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts Section -->
            <div class="row mb-4">
                <!-- Pendapatan Harian (Bar Chart) -->
                <div class="col-lg-4 mb-4">
                    <div class="premium-card">
                        <div class="premium-card-header">
                            <div>
                                <h6 class="mb-0 font-weight-bold">Pendapatan Harian</h6>
                                <select id="revenueFilter" class="form-control form-control-sm" style="width: auto; border-radius: 8px; border: 2px solid #e5e7eb; font-size: 0.8rem; padding: 0.25rem 0.5rem; margin-top: 0.25rem;">
                                    <option value="7">7 Hari Terakhir</option>
                                    <option value="14">14 Hari Terakhir</option>
                                    <option value="30">30 Hari Terakhir</option>
                                    <option value="month">Bulan Ini</option>
                                    <option value="custom">Pilih Tanggal...</option>
                                </select>
                                <div id="customDateRange" style="display: none; margin-top: 0.5rem;">
                                    <div style="display: flex; gap: 0.5rem; align-items: center;">
                                        <input type="date" id="startDate" class="form-control form-control-sm" style="border-radius: 8px; font-size: 0.75rem; padding: 0.25rem 0.5rem;">
                                        <span style="color: #6b7280; font-size: 0.75rem;">s/d</span>
                                        <input type="date" id="endDate" class="form-control form-control-sm" style="border-radius: 8px; font-size: 0.75rem; padding: 0.25rem 0.5rem;">
                                        <button type="button" id="applyDateRange" class="btn btn-sm btn-primary" style="border-radius: 6px; font-size: 0.75rem; padding: 0.25rem 0.75rem;">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <i class="fas fa-chart-line" style="color: #2563eb;"></i>
                        </div>
                        <div class="premium-card-body">
                            <div class="chart-container" style="height: 280px;">
                                <canvas id="dailyRevenueChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SM3 vs Transaksi (Dual Line Chart) -->
                <div class="col-lg-4 mb-4">
                    <div class="premium-card">
                        <div class="premium-card-header">
                            <div>
                                <h6 class="mb-0 font-weight-bold">Volume & Transaksi</h6>
                                <select id="volumeFilter" class="form-control form-control-sm" style="width: auto; border-radius: 8px; border: 2px solid #e5e7eb; font-size: 0.8rem; padding: 0.25rem 0.5rem; margin-top: 0.25rem;">
                                    <option value="year">Tahun Ini</option>
                                    <option value="6months">6 Bulan Terakhir</option>
                                    <option value="3months">3 Bulan Terakhir</option>
                                </select>
                            </div>
                            <i class="fas fa-chart-bar" style="color: #2563eb;"></i>
                        </div>
                        <div class="premium-card-body">
                            <div class="chart-container" style="height: 280px;">
                                <canvas id="volumeTransactionChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Monthly Target -->
                <div class="col-lg-4 mb-4">
                    <div class="premium-card">
                        <div class="premium-card-header">
                            <div>
                                <h6 class="mb-0 font-weight-bold">Target Bulanan</h6>
                                <select id="targetMonthFilter" class="form-control form-control-sm" style="width: auto; border-radius: 8px; border: 2px solid #e5e7eb; font-size: 0.8rem; padding: 0.25rem 0.5rem; margin-top: 0.25rem;">
                                    <option value="current">Bulan Ini</option>
                                    <?php
                                    $months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                                    for($m = 1; $m <= 12; $m++) {
                                        echo '<option value="'.$m.'">'.$months[$m-1].' '.date('Y').'</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                            <i class="fas fa-bullseye" style="color: #2563eb;"></i>
                        </div>
                        <div class="premium-card-body text-center">
                            <?php 
                            $transaksi_actual = isset($stats['total_transaksi_month']) ? $stats['total_transaksi_month'] : 0;
                            $transaksi_target = 250;
                            $percentage = $transaksi_target > 0 ? min(round(($transaksi_actual / $transaksi_target) * 100), 100) : 0;
                            $dashoffset = 264 - (264 * $percentage / 100);
                            ?>
                            <div class="progress-circle-premium mx-auto" style="margin-top: 30px;">
                                <svg viewBox="0 0 100 100" style="width: 160px; height: 160px;">
                                    <circle cx="50" cy="50" r="42" fill="none" stroke="#f0f0f0" stroke-width="10"/>
                                    <circle cx="50" cy="50" r="42" fill="none" stroke="url(#gradient)" stroke-width="10"
                                            stroke-dasharray="264" stroke-dashoffset="<?= $dashoffset ?>"
                                            transform="rotate(-90 50 50)" stroke-linecap="round"/>
                                    <defs>
                                        <linearGradient id="gradient" x1="0%" y1="0%" x2="100%" y2="100%">
                                            <stop offset="0%" style="stop-color:#1e3a8a;stop-opacity:1" />
                                            <stop offset="100%" style="stop-color:#2563eb;stop-opacity:1" />
                                        </linearGradient>
                                    </defs>
                                    <text x="50" y="50" text-anchor="middle" dy="0.35em" 
                                          style="font-size: 28px; font-weight: 800; fill: #2d3748;"><?= $percentage ?>%</text>
                                </svg>
                            </div>
                            <p class="text-muted mt-3 mb-1" style="font-size: 0.9rem;">
                                <strong><?= number_format($transaksi_actual) ?></strong> Transaksi
                            </p>
                            <small class="text-muted">Target: <?= number_format($transaksi_target) ?> Transaksi / Bulan</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Section - Transaksi & Customers -->
            <div class="row">
                <!-- Transaksi Terbaru -->
                <div class="col-lg-8 mb-4">
                    <div class="premium-card">
                        <div class="premium-card-header">
                            <div>
                                <h6 class="mb-0 font-weight-bold">Transaksi Terbaru</h6>
                                <small class="text-muted">4 transaksi terakhir</small>
                            </div>
                            <a href="<?= base_url('craddle-v2') ?>" class="btn btn-sm btn-outline-primary" style="border-radius: 8px; font-size: 0.85rem;">
                                Lihat semua <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        </div>
                        <div class="premium-card-body">
                            <div class="row">
                                <?php if(isset($recent_transactions) && !empty($recent_transactions)): ?>
                                    <?php 
                                    $colors = [
                                        ['bg' => '#E8D5F2', 'border' => '#C499E8'],
                                        ['bg' => '#D4F4DD', 'border' => '#87E8A3'],
                                        ['bg' => '#FFF4D9', 'border' => '#FFE082'],
                                        ['bg' => '#D5E8F7', 'border' => '#90C9E8']
                                    ];
                                    $limit = array_slice($recent_transactions, 0, 4);
                                    foreach($limit as $index => $trans): 
                                    $color = $colors[$index % 4];
                                    ?>
                                    <div class="col-md-6 mb-3">
                                        <div class="premium-project-card" style="background: <?= $color['bg'] ?>; border-left: 4px solid <?= $color['border'] ?>;">
                                            <div class="d-flex justify-content-between align-items-start mb-2">
                                                <h6 class="mb-0 font-weight-bold" style="color: #2d3748; font-size: 0.95rem;"><?= $trans['customer_name'] ?></h6>
                                                <span class="badge" style="background: <?= $color['border'] ?>; color: #2d3748; font-weight: 600; padding: 4px 10px;"><?= $trans['no_unit'] ?></span>
                                            </div>
                                            <p class="small mb-2" style="color: #4a5568;">
                                                <i class="far fa-calendar-alt"></i> <?= date('d M Y', strtotime($trans['tanggal'])) ?>
                                            </p>
                                            <div class="d-flex justify-content-between align-items-center pt-2" style="border-top: 1px solid rgba(0,0,0,0.05);">
                                                <span class="small" style="color: #4a5568;"><strong style="color: #2d3748;"><?= number_format($trans['sm3'], 2) ?></strong> SM3</span>
                                                <span class="font-weight-bold" style="color: #059669; font-size: 1.05rem;">
                                                    Rp <?= number_format($trans['total_rupiah']/1000, 0) ?>K
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="col-12 text-center py-5">
                                        <i class="fas fa-folder-open fa-3x text-muted mb-3" style="opacity: 0.5;"></i>
                                        <p class="text-muted mb-0">Belum ada transaksi</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Top Customers -->
                <div class="col-lg-4 mb-4">
                    <div class="premium-card">
                        <div class="premium-card-header">
                            <div>
                                <h6 class="mb-0 font-weight-bold">Top Customers</h6>
                                <small class="text-muted">Customer terbaik</small>
                            </div>
                        </div>
                        <div class="premium-card-body">
                            <?php if(isset($stats['top_customer_name']) && !empty($stats['top_customer_name'])): ?>
                            <div class="premium-member-item premium-member-top">
                                <div class="d-flex align-items-center">
                                    <div class="premium-avatar" style="background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);">
                                        <?= strtoupper(substr($stats['top_customer_name'], 0, 2)) ?>
                                    </div>
                                    <div class="flex-grow-1 ml-3">
                                        <h6 class="mb-0 font-weight-bold" style="color: #2d3748; font-size: 0.95rem;"><?= $stats['top_customer_name'] ?></h6>
                                        <small style="color: #2563eb; font-weight: 600;"><i class="fas fa-trophy"></i> Top Customer</small>
                                    </div>
                                    <i class="fas fa-medal" style="color: #FFD700; font-size: 1.5rem;"></i>
                                </div>
                            </div>
                            <?php endif; ?>
                            
                            <?php if(isset($recent_transactions) && !empty($recent_transactions)): ?>
                                <?php 
                                $unique_customers = [];
                                $avatarColors = [
                                    'linear-gradient(135deg, #56ab2f 0%, #a8e063 100%)',
                                    'linear-gradient(135deg, #f093fb 0%, #f5576c 100%)',
                                    'linear-gradient(135deg, #4facfe 0%, #00f2fe 100%)',
                                    'linear-gradient(135deg, #fa709a 0%, #fee140 100%)'
                                ];
                                $colorIndex = 0;
                                foreach($recent_transactions as $trans) {
                                    if(!in_array($trans['customer_name'], $unique_customers)) {
                                        $unique_customers[] = $trans['customer_name'];
                                        if(count($unique_customers) <= 4 && $trans['customer_name'] != (isset($stats['top_customer_name']) ? $stats['top_customer_name'] : '')):
                                ?>
                                <div class="premium-member-item">
                                    <div class="d-flex align-items-center">
                                        <div class="premium-avatar" style="background: <?= $avatarColors[$colorIndex % 4] ?>;">
                                            <?= strtoupper(substr($trans['customer_name'], 0, 2)) ?>
                                        </div>
                                        <div class="flex-grow-1 ml-3">
                                            <h6 class="mb-0" style="color: #2d3748; font-size: 0.9rem;"><?= $trans['customer_name'] ?></h6>
                                            <small class="text-muted">Customer</small>
                                        </div>
                                        <i class="far fa-comment-dots" style="color: #cbd5e0; font-size: 1.2rem;"></i>
                                    </div>
                                </div>
                                <?php 
                                        $colorIndex++;
                                        endif;
                                    }
                                } 
                                ?>
                            <?php else: ?>
                                <div class="text-center py-4">
                                    <i class="fas fa-users fa-2x text-muted mb-2" style="opacity: 0.5;"></i>
                                    <p class="text-muted small mb-0">Belum ada data customer</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('Chart.js initialization started...');
    
    // Prepare data from PHP
    <?php
    // Daily Revenue Data (Last 7 days)
    $daily_labels = [];
    $daily_values = [];
    
    // Create associative array for quick lookup
    $revenue_by_date = [];
    if (!empty($daily_revenue)) {
        foreach ($daily_revenue as $day) {
            $revenue_by_date[$day['tanggal']] = round($day['total'] / 1000, 0);
        }
    }
    
    // Generate all dates for last 7 days
    for ($i = 6; $i >= 0; $i--) {
        $date = date('Y-m-d', strtotime("-$i days"));
        $daily_labels[] = date('d M', strtotime($date));
        $daily_values[] = isset($revenue_by_date[$date]) ? $revenue_by_date[$date] : 0;
    }
    
    // Volume & Transaction Data
    $volume_labels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];
    $sm3_data = array_fill(0, 12, 0);
    $trans_count_data = array_fill(0, 12, 0);
    
    if (!empty($volume_transaction)) {
        foreach ($volume_transaction as $vol) {
            $month_idx = $vol['bulan'] - 1;
            $sm3_data[$month_idx] = round($vol['total_sm3'], 1);
            $trans_count_data[$month_idx] = (int)$vol['total_transaksi'];
        }
    }
    ?>
    
    var dailyLabels = <?= json_encode($daily_labels) ?>;
    var dailyValues = <?= json_encode($daily_values) ?>;
    var volumeLabels = <?= json_encode($volume_labels) ?>;
    var sm3Data = <?= json_encode($sm3_data) ?>;
    var transCountData = <?= json_encode($trans_count_data) ?>;
    
    console.log('Daily Labels:', dailyLabels);
    console.log('Daily Values:', dailyValues);
    console.log('SM3 Data:', sm3Data);
    console.log('Trans Count:', transCountData);
    
    // Declare chart variables for later updates
    var revenueChart, volumeChart;
    
    // 1. Daily Revenue Line Chart
    var ctx1 = document.getElementById('dailyRevenueChart');
    if (ctx1) {
        console.log('Creating daily revenue chart...');
        revenueChart = new Chart(ctx1, {
            type: 'line',
            data: {
                labels: dailyLabels,
                datasets: [{
                    label: 'Pendapatan',
                    data: dailyValues,
                    borderColor: '#2563eb',
                    backgroundColor: function(context) {
                        const ctx = context.chart.ctx;
                        const gradient = ctx.createLinearGradient(0, 0, 0, 300);
                        gradient.addColorStop(0, 'rgba(37, 99, 235, 0.3)');
                        gradient.addColorStop(1, 'rgba(37, 99, 235, 0.0)');
                        return gradient;
                    },
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 5,
                    pointBackgroundColor: '#2563eb',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointHoverRadius: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1e293b',
                        padding: 12,
                        titleColor: '#fff',
                        bodyColor: '#fff',
                        displayColors: false,
                        callbacks: {
                            label: function(context) {
                                var value = context.parsed.y;
                                if (value >= 1000) {
                                    return 'Rp ' + (value/1000).toFixed(1) + ' Juta';
                                } else {
                                    return 'Rp ' + value.toFixed(0) + ' Ribu';
                                }
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: {
                            font: { size: 11 },
                            color: '#6b7280'
                        }
                    },
                    y: {
                        beginAtZero: true,
                        grid: { 
                            color: '#f0f0f0',
                            drawBorder: false
                        },
                        ticks: {
                            callback: function(value) {
                                if (value >= 1000) {
                                    return 'Rp ' + (value/1000).toFixed(0) + 'M';
                                } else {
                                    return 'Rp ' + value + 'K';
                                }
                            },
                            font: { size: 11 },
                            color: '#6b7280'
                        }
                    }
                }
            }
        });
        console.log('Daily revenue chart created successfully');
    } else {
        console.error('Canvas element dailyRevenueChart not found!');
    }

    // 2. SM3 vs Transaction Bar Chart
    var ctx2 = document.getElementById('volumeTransactionChart');
    if (ctx2) {
        console.log('Creating volume transaction chart...');
        volumeChart = new Chart(ctx2, {
            type: 'bar',
            data: {
                labels: volumeLabels,
                datasets: [
                    {
                        label: 'SM3 Volume',
                        data: sm3Data,
                        backgroundColor: 'rgba(37, 99, 235, 0.8)',
                        borderRadius: 6,
                        barThickness: 12,
                        yAxisID: 'y'
                    },
                    {
                        label: 'Jumlah Transaksi',
                        data: transCountData,
                        backgroundColor: 'rgba(22, 163, 74, 0.8)',
                        borderRadius: 6,
                        barThickness: 12,
                        yAxisID: 'y1'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        labels: {
                            usePointStyle: true,
                            padding: 15,
                            font: { size: 11 }
                        }
                    },
                    tooltip: {
                        backgroundColor: '#1e293b',
                        padding: 12,
                        displayColors: true
                    }
                },
                scales: {
                    x: {
                        grid: { display: false }
                    },
                    y: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                        beginAtZero: true,
                        grid: { color: '#f0f0f0' },
                        ticks: {
                            callback: function(value) {
                                return value + ' SM3';
                            }
                        }
                    },
                    y1: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        beginAtZero: true,
                        grid: { display: false },
                        ticks: {
                            callback: function(value) {
                                return value + ' Tx';
                            }
                        }
                    }
                }
            }
        });
        console.log('Volume transaction chart created successfully');
    } else {
        console.error('Canvas element volumeTransactionChart not found!');
    }
    
    console.log('Chart.js initialization completed');
    
    // Revenue Filter Change
    var revenueFilterElement = document.getElementById('revenueFilter');
    if (revenueFilterElement) {
        revenueFilterElement.addEventListener('change', function() {
            var period = this.value;
            var customDateRange = document.getElementById('customDateRange');
            
            console.log('Revenue filter changed to:', period);
            
            if (period === 'custom') {
                // Show custom date inputs
                customDateRange.style.display = 'block';
                return;
            } else {
                // Hide custom date inputs
                customDateRange.style.display = 'none';
            }
            
            var url = '<?= base_url('dashboard/get_revenue_data') ?>?period=' + period;
            console.log('Fetching from:', url);
            
            fetch(url)
                .then(response => {
                    console.log('Response status:', response.status);
                    return response.json();
                })
                .then(data => {
                    console.log('Revenue data received:', data);
                    if (revenueChart) {
                        revenueChart.data.labels = data.labels;
                        revenueChart.data.datasets[0].data = data.values;
                        revenueChart.update();
                        console.log('Revenue chart updated');
                    } else {
                        console.error('revenueChart not found!');
                    }
                })
                .catch(error => {
                    console.error('Error fetching revenue data:', error);
                    alert('Gagal memuat data pendapatan. Silakan coba lagi.');
                });
        });
    } else {
        console.error('revenueFilter element not found!');
    }
    
    // Volume Filter Change
    var volumeFilterElement = document.getElementById('volumeFilter');
    if (volumeFilterElement) {
        volumeFilterElement.addEventListener('change', function() {
            var period = this.value;
            console.log('Volume filter changed to:', period);
            
            var url = '<?= base_url('dashboard/get_volume_data') ?>?period=' + period;
            console.log('Fetching from:', url);
            
            fetch(url)
                .then(response => {
                    console.log('Response status:', response.status);
                    return response.json();
                })
                .then(data => {
                    console.log('Volume data received:', data);
                    if (volumeChart) {
                        volumeChart.data.labels = data.labels;
                        volumeChart.data.datasets[0].data = data.sm3;
                        volumeChart.data.datasets[1].data = data.transactions;
                        volumeChart.update();
                        console.log('Volume chart updated');
                    } else {
                        console.error('volumeChart not found!');
                    }
                })
                .catch(error => {
                    console.error('Error fetching volume data:', error);
                    alert('Gagal memuat data volume. Silakan coba lagi.');
                });
        });
    } else {
        console.error('volumeFilter element not found!');
    }
    
    // Target Month Filter Change
    var targetFilterElement = document.getElementById('targetMonthFilter');
    if (targetFilterElement) {
        targetFilterElement.addEventListener('change', function() {
            var month = this.value;
            console.log('Target filter changed to:', month);
            
            var url = '<?= base_url('dashboard/get_target_data') ?>?month=' + month;
            console.log('Fetching from:', url);
            
            fetch(url)
                .then(response => {
                    console.log('Response status:', response.status);
                    return response.json();
                })
                .then(data => {
                    console.log('Target data received:', data);
                    // Update progress circle
                    var percentage = data.percentage;
                    var dashoffset = 264 - (264 * percentage / 100);
                    
                    var circleElement = document.querySelector('.progress-circle-premium circle:nth-child(2)');
                    var textElement = document.querySelector('.progress-circle-premium text');
                    var actualElement = document.querySelector('.premium-card-body p strong');
                    
                    if (circleElement) {
                        circleElement.setAttribute('stroke-dashoffset', dashoffset);
                    }
                    if (textElement) {
                        textElement.textContent = percentage + '%';
                    }
                    if (actualElement) {
                        actualElement.textContent = data.actual.toLocaleString('id-ID');
                    }
                    console.log('Target chart updated');
                })
                .catch(error => {
                    console.error('Error fetching target data:', error);
                    alert('Gagal memuat data target. Silakan coba lagi.');
                });
        });
    } else {
        console.error('targetMonthFilter element not found!');
    }
    
    // Apply Custom Date Range
    var applyButtonElement = document.getElementById('applyDateRange');
    if (applyButtonElement) {
        applyButtonElement.addEventListener('click', function() {
            var startDate = document.getElementById('startDate').value;
            var endDate = document.getElementById('endDate').value;
            
            console.log('Applying custom date range:', startDate, 'to', endDate);
            
            if (!startDate || !endDate) {
                alert('Mohon pilih tanggal mulai dan tanggal akhir');
                return;
            }
            
            if (startDate > endDate) {
                alert('Tanggal mulai tidak boleh lebih besar dari tanggal akhir');
                return;
            }
            
            var url = '<?= base_url('dashboard/get_revenue_data') ?>?period=custom&start_date=' + startDate + '&end_date=' + endDate;
            console.log('Fetching from:', url);
            
            fetch(url)
                .then(response => {
                    console.log('Response status:', response.status);
                    return response.json();
                })
                .then(data => {
                    console.log('Custom date revenue data received:', data);
                    if (revenueChart) {
                        revenueChart.data.labels = data.labels;
                        revenueChart.data.datasets[0].data = data.values;
                        revenueChart.update();
                        console.log('Revenue chart updated with custom dates');
                    }
                })
                .catch(error => {
                    console.error('Error fetching custom date revenue:', error);
                    alert('Gagal memuat data dengan tanggal custom. Silakan coba lagi.');
                });
        });
    } else {
        console.error('applyDateRange button not found!');
    }
    
    console.log('All event listeners initialized successfully');
});
</script>

<style>
/* Premium Dashboard Styles */
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f7fafc;
}

/* Premium Stats Cards */
.premium-stats-card {
    background: white;
    border-radius: 16px;
    padding: 2rem;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    border: 1px solid rgba(0, 0, 0, 0.03);
}

.premium-stats-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 40px rgba(0, 0, 0, 0.12);
}

.premium-icon-circle {
    width: 70px;
    height: 70px;
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    color: white;
    flex-shrink: 0;
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
}

.stats-number-large {
    font-size: 2.5rem;
    font-weight: 800;
    color: #1a202c;
    line-height: 1;
    margin-bottom: 0.5rem;
    letter-spacing: -1px;
}

.stats-label-small {
    font-size: 0.85rem;
    color: #718096;
    font-weight: 600;
    text-transform: capitalize;
}

/* Premium Card Style */
.premium-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
    overflow: hidden;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    border: 1px solid rgba(0, 0, 0, 0.03);
}

.premium-card:hover {
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.10);
    transform: translateY(-2px);
}

.premium-card-header {
    padding: 1.5rem 2rem;
    border-bottom: 2px solid #f7fafc;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: linear-gradient(to right, #fafafa 0%, #ffffff 100%);
}

.premium-card-header h6 {
    font-weight: 700;
    color: #1a202c;
    font-size: 1rem;
    letter-spacing: -0.3px;
}

.premium-card-body {
    padding: 2rem;
}

/* Premium Project Cards */
.premium-project-card {
    padding: 1.5rem;
    border-radius: 12px;
    transition: all 0.3s ease;
    cursor: pointer;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
}

.premium-project-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
}

/* Premium Team Members */
.premium-member-item {
    padding: 1rem 0;
    border-bottom: 1px solid #f7fafc;
    transition: all 0.3s ease;
}

.premium-member-item:hover {
    background: #f8f9fa;
    padding-left: 0.5rem;
    padding-right: 0.5rem;
    border-radius: 8px;
}

.premium-member-item:last-child {
    border-bottom: none;
}

.premium-member-top {
    background: linear-gradient(135deg, #f8f9ff 0%, #fef5ff 100%);
    border-radius: 12px;
    padding: 1.25rem;
    margin-bottom: 1rem;
    border: 2px solid #e9d8fd;
}

.premium-avatar {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    font-weight: 700;
    color: white;
    flex-shrink: 0;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

/* Chart Container */
.chart-container {
    position: relative;
}

@media (max-width: 768px) {
    .stats-number-large {
        font-size: 2rem;
    }
    
    .premium-icon-circle {
        width: 60px;
        height: 60px;
        font-size: 24px;
    }
    
    .premium-stats-card,
    .premium-card-body,
    .premium-card-header {
        padding: 1.25rem;
    }
}
</style>
