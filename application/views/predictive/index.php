<style>
/* Predictive Delivery Dashboard Styles */
.predictive-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 180px;
    margin: -1.5rem -1.5rem 0 -1.5rem;
    padding: 2rem 3rem 5rem 3rem;
    position: relative;
}

.predictive-card {
    background: white;
    border-radius: 15px;
    box-shadow: 0 2px 15px rgba(0,0,0,0.08);
    border: none;
    margin-bottom: 1.5rem;
}

.traffic-badge-green { 
    background: #10b981; 
    color: white;
    padding: 0.35rem 0.75rem;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 600;
}

.traffic-badge-yellow { 
    background: #f59e0b; 
    color: white;
    padding: 0.35rem 0.75rem;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 600;
}

.traffic-badge-red { 
    background: #ef4444; 
    color: white;
    padding: 0.35rem 0.75rem;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 600;
}

.risk-badge-low {
    background: #10b981;
    color: white;
    padding: 0.25rem 0.6rem;
    border-radius: 12px;
    font-size: 0.75rem;
    font-weight: 600;
}

.risk-badge-medium {
    background: #f59e0b;
    color: white;
    padding: 0.25rem 0.6rem;
    border-radius: 12px;
    font-size: 0.75rem;
    font-weight: 600;
}

.risk-badge-high {
    background: #ef4444;
    color: white;
    padding: 0.25rem 0.6rem;
    border-radius: 12px;
    font-size: 0.75rem;
    font-weight: 600;
}

.route-timeline {
    position: relative;
    padding-left: 40px;
}

.route-timeline::before {
    content: '';
    position: absolute;
    left: 15px;
    top: 0;
    bottom: 0;
    width: 3px;
    background: linear-gradient(to bottom, #667eea, #764ba2);
}

.route-item {
    position: relative;
    margin-bottom: 1.5rem;
    padding: 1rem;
    background: #f9fafb;
    border-radius: 10px;
    border-left: 3px solid #667eea;
}

.route-item::before {
    content: '';
    position: absolute;
    left: -28px;
    top: 20px;
    width: 12px;
    height: 12px;
    background: #667eea;
    border-radius: 50%;
    border: 3px solid white;
    box-shadow: 0 2px 8px rgba(102, 126, 234, 0.4);
}

.stat-icon-circle {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
}

.traffic-light-icon {
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
    font-size: 0.9rem;
    color: #6b7280;
}
</style>

<!-- Header -->
<div class="predictive-header">
    <div class="d-flex justify-content-between align-items-start">
        <div>
            <h1 class="text-white fw-bold mb-2">
                <i class="fas fa-route me-2"></i>
                Predictive Delivery Schedule
            </h1>
            <p class="text-white-50 mb-0">Traffic-Aware Delivery Prediction with Real-time Analysis</p>
        </div>
        <div class="text-end">
            <div class="bg-white bg-opacity-10 rounded px-3 py-2">
                <div class="text-white-50 small">Delivery Date</div>
                <div class="text-white fw-bold"><?= date('d M Y', strtotime($delivery_date)) ?></div>
            </div>
        </div>
    </div>
</div>

<!-- Filter Section -->
<div class="container-fluid" style="margin-top: -3rem; position: relative; z-index: 10;">
    <div class="predictive-card">
        <div class="card-body">
            <form method="GET" action="<?= base_url('predictive') ?>" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label fw-semibold">
                        <i class="fas fa-calendar text-primary me-1"></i> Delivery Date
                    </label>
                    <input type="date" name="delivery_date" class="form-control" 
                           value="<?= $delivery_date ?>" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">
                        <i class="fas fa-clock text-primary me-1"></i> Departure Time
                    </label>
                    <input type="time" name="departure_time" class="form-control" 
                           value="<?= $departure_time ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">
                        <i class="fas fa-map-marker-alt text-primary me-1"></i> Zona
                    </label>
                    <select name="zona" class="form-select">
                        <option value="">All Zones</option>
                        <option value="ZONA A" <?= $zona === 'ZONA A' ? 'selected' : '' ?>>ZONA A</option>
                        <option value="ZONA B" <?= $zona === 'ZONA B' ? 'selected' : '' ?>>ZONA B</option>
                        <option value="ZONA C" <?= $zona === 'ZONA C' ? 'selected' : '' ?>>ZONA C</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="fas fa-search me-1"></i> Generate Prediction
                    </button>
                    <button type="button" class="btn btn-success" id="btnRealTimeAPI">
                        <i class="fas fa-satellite-dish me-1"></i> Use Google Maps
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Summary Statistics -->
<div class="container-fluid mt-4">
    <div class="row g-3">
        <div class="col-md-3">
            <div class="predictive-card">
                <div class="card-body d-flex align-items-center">
                    <div class="stat-icon-circle bg-primary bg-opacity-10 text-primary me-3">
                        <i class="fas fa-truck"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Total Customers</div>
                        <div class="h3 mb-0 fw-bold"><?= $summary['total_customers'] ?></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="predictive-card">
                <div class="card-body d-flex align-items-center">
                    <div class="stat-icon-circle bg-danger bg-opacity-10 text-danger me-3">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div>
                        <div class="text-muted small">High Risk Deliveries</div>
                        <div class="h3 mb-0 fw-bold text-danger">
                            <?= $summary['high_risk_count'] ?>
                            <span class="small text-muted">(<?= $summary['high_risk_percent'] ?>%)</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="predictive-card">
                <div class="card-body d-flex align-items-center">
                    <div class="stat-icon-circle bg-warning bg-opacity-10 text-warning me-3">
                        <i class="fas fa-traffic-light"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Total Traffic Lights</div>
                        <div class="h3 mb-0 fw-bold"><?= $summary['total_traffic_lights'] ?></div>
                        <div class="small text-muted">~<?= $summary['total_traffic_lights'] * 2 ?> min delay</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="predictive-card">
                <div class="card-body d-flex align-items-center">
                    <div class="stat-icon-circle bg-success bg-opacity-10 text-success me-3">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Est. Completion</div>
                        <div class="h3 mb-0 fw-bold"><?= $summary['estimated_completion_time'] ?></div>
                        <div class="small text-muted"><?= $summary['estimated_total_time'] ?> min total</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Route Timeline -->
<div class="container-fluid mt-4">
    <div class="predictive-card">
        <div class="card-header bg-white border-bottom">
            <h5 class="mb-0 fw-bold">
                <i class="fas fa-route text-primary me-2"></i>
                Optimized Delivery Route
            </h5>
        </div>
        <div class="card-body p-4">
            <?php if (empty($predictions)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                    <p class="text-muted">No predictions available. Select delivery date and generate prediction.</p>
                </div>
            <?php else: ?>
                <div class="route-timeline">
                    <?php foreach ($predictions as $index => $pred): ?>
                        <div class="route-item">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <span class="badge bg-primary">#<?= $pred['route_sequence'] ?></span>
                                    <strong class="ms-2"><?= htmlspecialchars($pred['nama_customer']) ?></strong>
                                    <span class="ms-2 text-muted small">
                                        <i class="fas fa-map-marker-alt"></i> <?= $pred['zona'] ?>
                                    </span>
                                </div>
                                <div class="text-end">
                                    <?php
                                        $traffic_class = strtolower($pred['traffic_condition']);
                                        $risk_class = strtolower($pred['risk_level']);
                                    ?>
                                    <span class="traffic-badge-<?= $traffic_class ?> me-1">
                                        <?= $pred['traffic_icon'] ?> <?= $pred['traffic_condition'] ?>
                                    </span>
                                    <span class="risk-badge-<?= $risk_class ?>">
                                        <?= $pred['risk_level'] ?> RISK
                                    </span>
                                </div>
                            </div>
                            
                            <div class="row g-3 mt-2">
                                <div class="col-md-2">
                                    <div class="small text-muted">Departure</div>
                                    <div class="fw-semibold"><?= $pred['recommended_departure_time'] ?></div>
                                </div>
                                <div class="col-md-2">
                                    <div class="small text-muted">Arrival</div>
                                    <div class="fw-semibold text-primary"><?= $pred['predicted_arrival_time'] ?></div>
                                </div>
                                <div class="col-md-2">
                                    <div class="small text-muted">Distance</div>
                                    <div class="fw-semibold">
                                        <i class="fas fa-road text-muted me-1"></i>
                                        <?= number_format($pred['route_distance_km'], 1) ?> km
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="small text-muted">Duration</div>
                                    <div class="fw-semibold">
                                        <i class="fas fa-hourglass-half text-muted me-1"></i>
                                        <?= $pred['estimated_duration_minutes'] ?> min
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="small text-muted">Traffic Delay</div>
                                    <div class="fw-semibold text-warning">
                                        <i class="fas fa-exclamation-circle me-1"></i>
                                        +<?= $pred['traffic_delay_minutes'] ?> min
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="small text-muted">Traffic Lights</div>
                                    <div class="traffic-light-icon">
                                        🚦 <?= $pred['traffic_light_count'] ?> lights
                                        <span class="text-muted">(+<?= $pred['traffic_light_delay_minutes'] ?>m)</span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mt-3 p-2 bg-white rounded border">
                                <div class="d-flex align-items-start">
                                    <i class="fas fa-info-circle text-info me-2 mt-1"></i>
                                    <div class="small">
                                        <strong>Recommendation:</strong> <?= $pred['notes'] ?>
                                        <?php if ($pred['alternative_route_available']): ?>
                                            <span class="badge bg-success ms-2">Alternative route available</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Risk Breakdown -->
                            <div class="mt-2">
                                <div class="small text-muted mb-1">Risk Score: <?= number_format($pred['risk_score'], 2) ?> / 1.00</div>
                                <div class="progress" style="height: 8px;">
                                    <?php
                                        $score_percent = $pred['risk_score'] * 100;
                                        $progress_class = $score_percent >= 70 ? 'bg-danger' : ($score_percent >= 50 ? 'bg-warning' : 'bg-success');
                                    ?>
                                    <div class="progress-bar <?= $progress_class ?>" 
                                         style="width: <?= $score_percent ?>%"></div>
                                </div>
                                <div class="small text-muted mt-1">
                                    Delay Probability: <?= $pred['delay_probability_percent'] ?>%
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Google Maps Integration Notice -->
<div class="container-fluid mt-4">
    <div class="alert alert-info">
        <i class="fas fa-info-circle me-2"></i>
        <strong>Google Maps API Integration:</strong> 
        Click "Use Google Maps" to get real-time traffic data from Google Maps API. 
        Make sure to configure your API key in <code>application/config/config.php</code>
        <pre class="mt-2 mb-0">$config['google_maps_api_key'] = 'YOUR_API_KEY_HERE';</pre>
    </div>
</div>

<script>
// Real-time Google Maps API call
document.getElementById('btnRealTimeAPI')?.addEventListener('click', function() {
    const deliveryDate = document.querySelector('input[name="delivery_date"]').value;
    const zona = document.querySelector('select[name="zona"]').value;
    const departureTime = document.querySelector('input[name="departure_time"]').value;
    
    Swal.fire({
        title: 'Fetching Real-time Traffic Data',
        html: 'Connecting to Google Maps API...',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
            
            fetch('<?= base_url('predictive/generate_with_maps') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `delivery_date=${deliveryDate}&zona=${zona}&departure_time=${departureTime}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Traffic Data Retrieved!',
                        html: `
                            <div class="text-start">
                                <p><strong>Total Customers:</strong> ${data.summary.total_customers}</p>
                                <p><strong>High Risk:</strong> ${data.summary.high_risk_count} deliveries</p>
                                <p><strong>Total Distance:</strong> ${data.summary.total_distance_km} km</p>
                                <p><strong>Est. Completion:</strong> ${data.summary.estimated_completion_time}</p>
                            </div>
                        `,
                        confirmButtonText: 'Reload Page'
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    throw new Error(data.message);
                }
            })
            .catch(error => {
                Swal.fire({
                    icon: 'error',
                    title: 'API Error',
                    text: error.message || 'Failed to fetch traffic data. Check API key configuration.'
                });
            });
        }
    });
});
</script>
