<style>
.premium-page-header {
    background: linear-gradient(135deg, #e74a3b 0%, #c0392b 100%);
    min-height: 160px;
    margin: -1.5rem -1.5rem 0 -1.5rem;
    padding: 2rem 3rem 5rem 3rem;
    position: relative;
}

.page-title {
    color: white;
    font-weight: 700;
    font-size: 1.8rem;
    margin-bottom: 0;
}

.alert-card {
    background: white;
    border-radius: 12px;
    padding: 1.5rem;
    margin-bottom: 1rem;
    border-left: 5px solid #e74a3b;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
    transition: all 0.2s ease;
    position: relative;
}

.alert-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
}

.alert-card.critical {
    border-left-color: #e74a3b;
    background: linear-gradient(135deg, rgba(231, 74, 59, 0.03), white);
}

.alert-card.warning {
    border-left-color: #f6c23e;
    background: linear-gradient(135deg, rgba(246, 194, 62, 0.03), white);
}

.alert-card.info {
    border-left-color: #36b9cc;
    background: linear-gradient(135deg, rgba(54, 185, 204, 0.03), white);
}

.alert-card.success {
    border-left-color: #1cc88a;
    background: linear-gradient(135deg, rgba(28, 200, 138, 0.03), white);
}

.alert-card.unread {
    background: linear-gradient(135deg, rgba(246, 194, 62, 0.1), white);
}

.alert-icon {
    width: 50px;
    height: 50px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: white;
}

.alert-icon.critical {
    background: linear-gradient(135deg, #e74a3b, #c0392b);
}

.alert-icon.warning {
    background: linear-gradient(135deg, #f6c23e, #dda20a);
}

.alert-icon.info {
    background: linear-gradient(135deg, #36b9cc, #258391);
}

.alert-icon.success {
    background: linear-gradient(135deg, #1cc88a, #13855c);
}

.alert-badge {
    position: absolute;
    top: 1rem;
    right: 1rem;
    padding: 0.4rem 0.8rem;
    border-radius: 6px;
    font-weight: 600;
    font-size: 0.7rem;
    text-transform: uppercase;
}

.alert-actions {
    margin-top: 1rem;
    padding-top: 1rem;
    border-top: 1px solid #f0f0f0;
}

.stats-summary {
    background: white;
    border-radius: 15px;
    padding: 1.5rem;
    box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
    text-align: center;
}

.stats-number-large {
    font-size: 2.5rem;
    font-weight: 800;
    margin: 0;
}

.filter-pills {
    background: white;
    border-radius: 12px;
    padding: 1rem;
    margin-bottom: 1.5rem;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
}

.filter-pill {
    display: inline-block;
    padding: 0.5rem 1.2rem;
    margin: 0.25rem;
    border-radius: 20px;
    border: 2px solid #e9ecef;
    background: white;
    cursor: pointer;
    transition: all 0.2s ease;
    font-weight: 600;
}

.filter-pill:hover {
    border-color: #2563eb;
    background: #f8f9fc;
}

.filter-pill.active {
    border-color: #2563eb;
    background: #2563eb;
    color: white;
}

.unread-indicator {
    width: 10px;
    height: 10px;
    background: #f6c23e;
    border-radius: 50%;
    display: inline-block;
    margin-right: 0.5rem;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}
</style>

<!-- Content Wrapper -->
<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">
        
        <!-- Header -->
        <div class="container-fluid premium-page-header">
            <div class="d-sm-flex align-items-center justify-content-between">
                <div>
                    <h1 class="page-title">
                        <i class="fas fa-bell"></i> Alert & Notification Center
                    </h1>
                    <p class="subtitle mb-0 mt-2">
                        <i class="fas fa-info-circle"></i> Multi-level alert system dengan acknowledgment
                    </p>
                </div>
                <div>
                    <button class="btn btn-light btn-sm mr-2" onclick="markAllAsRead()">
                        <i class="fas fa-check-double"></i> Mark All Read
                    </button>
                    <button class="btn btn-warning btn-sm" onclick="refreshAlerts()">
                        <i class="fas fa-sync-alt"></i> Refresh
                    </button>
                </div>
            </div>
        </div>

        <div class="container-fluid px-4" style="margin-top: -4.5rem; position: relative; z-index: 10;">
            
            <!-- Summary Stats -->
            <div class="row mb-4">
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="stats-summary">
                        <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #e74a3b, #c0392b); 
                                    border-radius: 12px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                            <i class="fas fa-exclamation-circle fa-2x text-white"></i>
                        </div>
                        <p class="stats-number-large text-danger" id="critical_count"><?= $summary['critical'] ?? 0 ?></p>
                        <p class="mb-0 text-muted font-weight-bold">CRITICAL</p>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="stats-summary">
                        <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #f6c23e, #dda20a); 
                                    border-radius: 12px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                            <i class="fas fa-exclamation-triangle fa-2x text-white"></i>
                        </div>
                        <p class="stats-number-large text-warning" id="warning_count"><?= $summary['warning'] ?? 0 ?></p>
                        <p class="mb-0 text-muted font-weight-bold">WARNING</p>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="stats-summary">
                        <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #36b9cc, #258391); 
                                    border-radius: 12px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                            <i class="fas fa-info-circle fa-2x text-white"></i>
                        </div>
                        <p class="stats-number-large text-info" id="info_count"><?= $summary['info'] ?? 0 ?></p>
                        <p class="mb-0 text-muted font-weight-bold">INFO</p>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="stats-summary">
                        <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #f6c23e, #dda20a); 
                                    border-radius: 12px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                            <i class="fas fa-envelope fa-2x text-white"></i>
                        </div>
                        <p class="stats-number-large" style="color: #f6c23e;" id="unread_count"><?= $summary['unread'] ?? 0 ?></p>
                        <p class="mb-0 text-muted font-weight-bold">UNREAD</p>
                    </div>
                </div>
            </div>

            <!-- Filter Pills -->
            <div class="filter-pills">
                <span class="filter-pill active" data-filter="all" onclick="filterAlerts('all')">
                    <i class="fas fa-list"></i> Semua (<?= count($alerts) ?>)
                </span>
                <span class="filter-pill" data-filter="critical" onclick="filterAlerts('critical')">
                    <i class="fas fa-exclamation-circle"></i> Critical (<?= $summary['critical'] ?? 0 ?>)
                </span>
                <span class="filter-pill" data-filter="warning" onclick="filterAlerts('warning')">
                    <i class="fas fa-exclamation-triangle"></i> Warning (<?= $summary['warning'] ?? 0 ?>)
                </span>
                <span class="filter-pill" data-filter="info" onclick="filterAlerts('info')">
                    <i class="fas fa-info-circle"></i> Info (<?= $summary['info'] ?? 0 ?>)
                </span>
                <span class="filter-pill" data-filter="unread" onclick="filterAlerts('unread')">
                    <i class="fas fa-envelope"></i> Unread (<?= $summary['unread'] ?? 0 ?>)
                </span>
                |
                <span class="filter-pill" data-type="CONTRACT" onclick="filterByType('CONTRACT')">
                    <i class="fas fa-file-contract"></i> Contract
                </span>
                <span class="filter-pill" data-type="DELIVERY" onclick="filterByType('DELIVERY')">
                    <i class="fas fa-truck"></i> Delivery
                </span>
                <span class="filter-pill" data-type="PAYMENT" onclick="filterByType('PAYMENT')">
                    <i class="fas fa-money-bill"></i> Payment
                </span>
                <span class="filter-pill" data-type="SYSTEM" onclick="filterByType('SYSTEM')">
                    <i class="fas fa-cog"></i> System
                </span>
            </div>

            <!-- Alert List -->
            <div id="alert-list">
                <?php if (empty($alerts)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-check-circle fa-4x text-success mb-3"></i>
                    <h5>Tidak Ada Alert</h5>
                    <p class="text-muted">Semua sistem berjalan normal</p>
                </div>
                <?php else: ?>
                    <?php foreach($alerts as $alert): ?>
                    <div class="alert-card <?= strtolower($alert['alert_level']) ?> <?= $alert['is_read'] == 0 ? 'unread' : '' ?>" 
                         data-id="<?= $alert['id_alert'] ?>"
                         data-level="<?= strtolower($alert['alert_level']) ?>"
                         data-type="<?= $alert['alert_type'] ?>"
                         data-read="<?= $alert['is_read'] ?>">
                        
                        <!-- Unread indicator -->
                        <?php if ($alert['is_read'] == 0): ?>
                        <div class="unread-indicator"></div>
                        <?php endif; ?>
                        
                        <!-- Alert badge -->
                        <span class="alert-badge badge badge-<?= strtolower($alert['alert_level']) === 'critical' ? 'danger' : strtolower($alert['alert_level']) ?>">
                            <?= $alert['alert_level'] ?>
                        </span>

                        <div class="d-flex">
                            <!-- Icon -->
                            <div class="alert-icon <?= strtolower($alert['alert_level']) ?> mr-3">
                                <?php
                                $icon = 'exclamation-circle';
                                if ($alert['alert_type'] == 'CONTRACT') $icon = 'file-contract';
                                elseif ($alert['alert_type'] == 'DELIVERY') $icon = 'truck';
                                elseif ($alert['alert_type'] == 'PAYMENT') $icon = 'money-bill-wave';
                                elseif ($alert['alert_type'] == 'SYSTEM') $icon = 'cog';
                                ?>
                                <i class="fas fa-<?= $icon ?>"></i>
                            </div>

                            <!-- Content -->
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="mb-2">
                                            <strong><?= $alert['alert_title'] ?></strong>
                                            <span class="badge badge-secondary ml-2"><?= $alert['alert_type'] ?></span>
                                        </h6>
                                        <p class="mb-2"><?= $alert['alert_message'] ?></p>
                                        
                                        <?php if (!empty($alert['suggested_action'])): ?>
                                        <div class="alert alert-light mb-0" style="border-left: 3px solid #2563eb;">
                                            <small>
                                                <strong><i class="fas fa-lightbulb"></i> Saran Tindakan:</strong><br>
                                                <?= $alert['suggested_action'] ?>
                                            </small>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="alert-actions">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">
                                            <i class="fas fa-clock"></i> <?= date('d M Y H:i', strtotime($alert['alert_date'])) ?>
                                            <?php if (!empty($alert['nama_customer'])): ?>
                                            | <i class="fas fa-building"></i> <?= $alert['nama_customer'] ?>
                                            <?php endif; ?>
                                        </small>
                                        <div>
                                            <?php if ($alert['status_alert'] == 'ACTIVE'): ?>
                                            <button class="btn btn-sm btn-success" onclick="acknowledgeAlert(<?= $alert['id_alert'] ?>)">
                                                <i class="fas fa-check"></i> Acknowledge
                                            </button>
                                            <button class="btn btn-sm btn-danger" onclick="dismissAlert(<?= $alert['id_alert'] ?>)">
                                                <i class="fas fa-times"></i> Dismiss
                                            </button>
                                            <?php else: ?>
                                            <span class="badge badge-secondary">
                                                <?= $alert['status_alert'] ?> by <?= $alert['resolved_by'] ?>
                                            </span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

        </div>
    </div>
</div>

<script>
// Filter alerts by level
function filterAlerts(level) {
    $('.filter-pill[data-filter]').removeClass('active');
    $('.filter-pill[data-filter="' + level + '"]').addClass('active');
    
    if (level === 'all') {
        $('.alert-card').show();
    } else if (level === 'unread') {
        $('.alert-card').hide();
        $('.alert-card[data-read="0"]').show();
    } else {
        $('.alert-card').hide();
        $('.alert-card[data-level="' + level + '"]').show();
    }
}

// Filter alerts by type
function filterByType(type) {
    $('.filter-pill[data-type]').removeClass('active');
    $('.filter-pill[data-type="' + type + '"]').addClass('active');
    $('.filter-pill[data-filter]').removeClass('active');
    
    $('.alert-card').hide();
    $('.alert-card[data-type="' + type + '"]').show();
}

// Acknowledge alert
function acknowledgeAlert(alertId) {
    Swal.fire({
        title: 'Acknowledge Alert',
        html: '<textarea id="resolution_notes" class="swal2-textarea" placeholder="Catatan tindakan yang diambil..."></textarea>',
        showCancelButton: true,
        confirmButtonText: 'Acknowledge',
        confirmButtonColor: '#1cc88a',
        preConfirm: () => {
            return $('#resolution_notes').val();
        }
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '<?= base_url("alert_system/acknowledge") ?>',
                type: 'POST',
                data: {
                    id_alert: alertId,
                    notes: result.value
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        Swal.fire('Success', 'Alert telah di-acknowledge', 'success').then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire('Error', response.message, 'error');
                    }
                }
            });
        }
    });
}

// Dismiss alert
function dismissAlert(alertId) {
    Swal.fire({
        title: 'Dismiss Alert?',
        text: 'Alert akan ditandai sebagai dismissed dan tidak muncul lagi.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, Dismiss',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#e74a3b'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '<?= base_url("alert_system/dismiss") ?>',
                type: 'POST',
                data: { id_alert: alertId },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        Swal.fire('Dismissed', 'Alert telah di-dismiss', 'success').then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire('Error', response.message, 'error');
                    }
                }
            });
        }
    });
}

// Mark all as read
function markAllAsRead() {
    Swal.fire({
        title: 'Mark All as Read?',
        text: 'Semua alert yang belum dibaca akan ditandai sebagai sudah dibaca.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, Mark All',
        confirmButtonColor: '#36b9cc'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '<?= base_url("alert_system/mark_all_read") ?>',
                type: 'POST',
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        Swal.fire('Success', 'Semua alert telah ditandai sebagai dibaca', 'success').then(() => {
                            location.reload();
                        });
                    }
                }
            });
        }
    });
}

// Refresh alerts
function refreshAlerts() {
    location.reload();
}

// Auto-refresh every 60 seconds
setInterval(function() {
    // Check for new alerts without reloading page
    $.ajax({
        url: '<?= base_url("alert_system/get_unread_count") ?>',
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success && response.data.count > 0) {
                // Show notification
                if (typeof toastr !== 'undefined') {
                    toastr.warning('Ada ' + response.data.count + ' alert baru!', 'New Alerts', {
                        timeOut: 5000,
                        closeButton: true,
                        progressBar: true,
                        onclick: function() { location.reload(); }
                    });
                }
            }
        }
    });
}, 60000);
</script>
