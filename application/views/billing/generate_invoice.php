<style>
.premium-page-header {
    background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%);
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

.generate-box {
    background: white;
    border-radius: 15px;
    padding: 2rem;
    box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
    margin-bottom: 2rem;
}

.invoice-preview {
    background: linear-gradient(135deg, #f8f9fc, #e9ecef);
    border-radius: 12px;
    padding: 1.5rem;
    margin-top: 1.5rem;
}

.invoice-item {
    background: white;
    border-radius: 10px;
    padding: 1.25rem;
    margin-bottom: 1rem;
    border-left: 4px solid #1cc88a;
    transition: all 0.2s ease;
}

.invoice-item:hover {
    transform: translateX(5px);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.invoice-item.take-or-pay {
    border-left-color: #f6c23e;
    background: linear-gradient(135deg, rgba(246, 194, 62, 0.05), rgba(246, 194, 62, 0.02));
}

.billing-type-badge {
    padding: 0.4rem 0.8rem;
    border-radius: 6px;
    font-weight: 600;
    font-size: 0.75rem;
    text-transform: uppercase;
}

.billing-type-badge.actual {
    background: #1cc88a;
    color: white;
}

.billing-type-badge.take-or-pay {
    background: #f6c23e;
    color: white;
}

.summary-card {
    background: white;
    border: 2px solid #1cc88a;
    border-radius: 12px;
    padding: 1.5rem;
    text-align: center;
}

.summary-card h3 {
    color: #1cc88a;
    font-weight: 800;
    font-size: 2rem;
    margin: 0;
}

.customer-select-card {
    background: white;
    border-radius: 10px;
    padding: 1rem;
    margin-bottom: 1rem;
    border: 2px solid transparent;
    cursor: pointer;
    transition: all 0.2s ease;
}

.customer-select-card:hover {
    border-color: #1cc88a;
    box-shadow: 0 4px 15px rgba(28, 200, 138, 0.2);
}

.customer-select-card.selected {
    border-color: #1cc88a;
    background: linear-gradient(135deg, rgba(28, 200, 138, 0.05), rgba(28, 200, 138, 0.02));
}

.fulfillment-bar {
    height: 8px;
    background: #e9ecef;
    border-radius: 4px;
    overflow: hidden;
    margin-top: 0.5rem;
}

.fulfillment-fill {
    height: 100%;
    background: linear-gradient(90deg, #1cc88a, #13855c);
    transition: width 0.3s ease;
}

.fulfillment-fill.warning {
    background: linear-gradient(90deg, #f6c23e, #dda20a);
}

.fulfillment-fill.danger {
    background: linear-gradient(90deg, #e74a3b, #c0392b);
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
                        <i class="fas fa-file-invoice-dollar"></i> Generate Invoice Bulanan
                    </h1>
                    <p class="subtitle mb-0 mt-2">
                        <i class="fas fa-calculator"></i> Sistem Take-or-Pay Billing
                    </p>
                </div>
                <a href="<?= base_url('billing') ?>" class="btn btn-light btn-sm">
                    <i class="fas fa-list"></i> Lihat Semua Invoice
                </a>
            </div>
        </div>

        <div class="container-fluid px-4" style="margin-top: -4.5rem; position: relative; z-index: 10;">
            
            <!-- Generate Form -->
            <div class="generate-box">
                <h5 class="mb-4"><i class="fas fa-cog"></i> Parameter Generate Invoice</h5>
                
                <form id="form-generate-invoice">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="bulan">Periode Bulan <span class="text-danger">*</span></label>
                                <input type="month" class="form-control" id="bulan" name="bulan" 
                                       value="<?= date('Y-m') ?>" required>
                                <small class="text-muted">Pilih bulan untuk generate invoice</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="id_customer">Customer (Opsional)</label>
                                <select class="form-control select2" id="id_customer" name="id_customer">
                                    <option value="">Semua Customer (POSTPAID)</option>
                                    <?php foreach($customers as $c): ?>
                                    <option value="<?= $c['id_customer'] ?>">
                                        <?= $c['nama_customer'] ?> - <?= $c['zona'] ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                                <small class="text-muted">Kosongkan untuk generate semua customer</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label>&nbsp;</label>
                            <button type="button" class="btn btn-success btn-block btn-lg" onclick="previewInvoice()">
                                <i class="fas fa-search"></i> Preview Invoice
                            </button>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-12">
                            <div class="alert alert-info mb-0">
                                <h6><i class="fas fa-info-circle"></i> Tentang Take-or-Pay Billing:</h6>
                                <ul class="mb-0">
                                    <li><strong>ACTUAL_USAGE:</strong> Customer ditagih sesuai volume yang dikirim (jika >= kontrak minimum)</li>
                                    <li><strong>TAKE_OR_PAY:</strong> Customer ditagih sesuai kontrak minimum (jika volume < minimum kontrak)</li>
                                    <li>Formula: <code>Billable Volume = MAX(Delivered Volume, Min Contract Volume)</code></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Preview Section (Hidden by default) -->
            <div id="preview-section" style="display: none;">
                
                <!-- Summary Cards -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="summary-card">
                            <h3 id="preview_total_customers">0</h3>
                            <p class="mb-0 text-muted">Total Customers</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="summary-card" style="border-color: #f6c23e;">
                            <h3 id="preview_total_invoices" style="color: #f6c23e;">0</h3>
                            <p class="mb-0 text-muted">Invoice Dibuat</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="summary-card" style="border-color: #2563eb;">
                            <h3 id="preview_total_volume" style="color: #2563eb;">0</h3>
                            <p class="mb-0 text-muted">Total Volume (Sm³)</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="summary-card" style="border-color: #1cc88a;">
                            <h3 id="preview_total_revenue" style="color: #1cc88a;">Rp 0</h3>
                            <p class="mb-0 text-muted">Total Revenue</p>
                        </div>
                    </div>
                </div>

                <!-- Invoice Preview List -->
                <div class="generate-box">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0"><i class="fas fa-list-check"></i> Preview Invoice</h5>
                        <button type="button" class="btn btn-success" onclick="confirmGenerate()">
                            <i class="fas fa-check-circle"></i> Konfirmasi & Generate
                        </button>
                    </div>

                    <div id="invoice-preview-list">
                        <!-- Will be populated via JavaScript -->
                    </div>
                </div>

            </div>

            <!-- Customer Selection for Preview (Optional) -->
            <div id="customer-selection" style="display: none;">
                <div class="generate-box">
                    <h5 class="mb-4"><i class="fas fa-users"></i> Pilih Customer untuk Preview</h5>
                    <div class="row" id="customer-list">
                        <!-- Will be populated via AJAX -->
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Initialize Select2
    $('.select2').select2({
        theme: 'bootstrap4',
        width: '100%'
    });
});

// Preview invoice
function previewInvoice() {
    const bulan = $('#bulan').val();
    const idCustomer = $('#id_customer').val();

    if (!bulan) {
        Swal.fire('Error', 'Mohon pilih periode bulan', 'error');
        return;
    }

    // Show loading
    Swal.fire({
        title: 'Memproses...',
        html: 'Menghitung invoice...',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    // Call preview API
    $.ajax({
        url: '<?= base_url("billing/preview_invoice") ?>',
        type: 'POST',
        data: {
            bulan: bulan + '-01',
            id_customer: idCustomer
        },
        dataType: 'json',
        success: function(response) {
            Swal.close();
            
            if (response.success) {
                displayPreview(response.data);
            } else {
                Swal.fire('Error', response.message, 'error');
            }
        },
        error: function() {
            Swal.close();
            Swal.fire('Error', 'Gagal memproses preview', 'error');
        }
    });
}

// Display preview
function displayPreview(data) {
    const invoices = data.invoices || [];
    
    // Update summary
    $('#preview_total_customers').text(data.summary.total_customers);
    $('#preview_total_invoices').text(data.summary.total_invoices);
    $('#preview_total_volume').text(Number(data.summary.total_volume).toFixed(1));
    $('#preview_total_revenue').text('Rp ' + formatNumber(data.summary.total_revenue));

    // Build invoice list
    let html = '';
    if (invoices.length === 0) {
        html = `
            <div class="alert alert-warning text-center">
                <i class="fas fa-exclamation-triangle fa-2x mb-3"></i>
                <h5>Tidak Ada Invoice</h5>
                <p>Tidak ada data pengiriman untuk periode ini, atau invoice sudah pernah dibuat sebelumnya.</p>
            </div>
        `;
    } else {
        invoices.forEach(function(inv) {
            const isTakeOrPay = inv.billing_type === 'TAKE_OR_PAY';
            const itemClass = isTakeOrPay ? 'invoice-item take-or-pay' : 'invoice-item';
            
            const fulfillment = inv.min_contract_vol > 0 ? 
                                (inv.delivered_volume / inv.min_contract_vol * 100) : 100;
            
            let fulfillmentClass = '';
            if (fulfillment >= 100) fulfillmentClass = '';
            else if (fulfillment >= 80) fulfillmentClass = 'warning';
            else fulfillmentClass = 'danger';
            
            html += `
                <div class="${itemClass}">
                    <div class="row align-items-center">
                        <div class="col-md-4">
                            <h6 class="mb-1"><strong>${inv.nama_customer}</strong></h6>
                            <small class="text-muted">${inv.no_invoice}</small><br>
                            <span class="billing-type-badge ${isTakeOrPay ? 'take-or-pay' : 'actual'}">
                                ${inv.billing_type}
                            </span>
                        </div>
                        <div class="col-md-3">
                            <small class="text-muted">Min Contract:</small>
                            <div><strong>${Number(inv.min_contract_vol).toFixed(2)} Sm³</strong></div>
                            <small class="text-muted">Delivered:</small>
                            <div><strong class="${isTakeOrPay ? 'text-warning' : 'text-success'}">${Number(inv.delivered_volume).toFixed(2)} Sm³</strong></div>
                            <div class="fulfillment-bar">
                                <div class="fulfillment-fill ${fulfillmentClass}" style="width: ${Math.min(fulfillment, 100)}%;"></div>
                            </div>
                            <small class="text-muted">${fulfillment.toFixed(1)}% terpenuhi</small>
                        </div>
                        <div class="col-md-2 text-center">
                            <small class="text-muted">Billable Volume:</small>
                            <h5 class="mb-0 text-primary"><strong>${Number(inv.billable_volume).toFixed(2)} Sm³</strong></h5>
                        </div>
                        <div class="col-md-3 text-right">
                            <small class="text-muted">Subtotal Gas:</small>
                            <div><strong>Rp ${formatNumber(inv.subtotal_gas)}</strong></div>
                            <small class="text-muted">Biaya Kirim:</small>
                            <div>+ Rp ${formatNumber(inv.total_biaya_kirim)}</div>
                            <hr class="my-1">
                            <h5 class="mb-0 text-success"><strong>Rp ${formatNumber(inv.total_tagihan)}</strong></h5>
                        </div>
                    </div>
                    ${isTakeOrPay ? `
                        <div class="alert alert-warning mt-2 mb-0">
                            <small><i class="fas fa-info-circle"></i> <strong>Take-or-Pay Applied:</strong> 
                            Customer ditagih minimum kontrak karena volume delivered (${Number(inv.delivered_volume).toFixed(2)} Sm³) 
                            kurang dari minimum (${Number(inv.min_contract_vol).toFixed(2)} Sm³)</small>
                        </div>
                    ` : ''}
                </div>
            `;
        });
    }

    $('#invoice-preview-list').html(html);
    $('#preview-section').slideDown();

    // Scroll to preview
    $('html, body').animate({
        scrollTop: $('#preview-section').offset().top - 100
    }, 500);
}

// Confirm and generate
function confirmGenerate() {
    Swal.fire({
        title: 'Konfirmasi Generate Invoice',
        html: 'Invoice akan dibuat dan <strong>tidak bisa diubah</strong> setelah di-generate. Lanjutkan?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, Generate!',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#1cc88a',
        cancelButtonColor: '#6c757d'
    }).then((result) => {
        if (result.isConfirmed) {
            executeGenerate();
        }
    });
}

// Execute generate
function executeGenerate() {
    const bulan = $('#bulan').val();
    const idCustomer = $('#id_customer').val();

    Swal.fire({
        title: 'Generating Invoice...',
        html: 'Mohon tunggu sebentar...',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    $.ajax({
        url: '<?= base_url("billing/generate_invoice") ?>',
        type: 'POST',
        data: {
            bulan: bulan + '-01',
            id_customer: idCustomer,
            created_by: '<?= $this->session->userdata("nama_lengkap") ?>'
        },
        dataType: 'json',
        success: function(response) {
            Swal.close();
            
            if (response.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Invoice Berhasil Di-generate!',
                    html: `
                        <p><strong>${response.data.count}</strong> invoice telah dibuat.</p>
                        <p>Total Revenue: <strong>Rp ${formatNumber(response.data.total_revenue)}</strong></p>
                    `,
                    confirmButtonColor: '#1cc88a'
                }).then(() => {
                    window.location.href = '<?= base_url("billing") ?>';
                });
            } else {
                Swal.fire('Error', response.message, 'error');
            }
        },
        error: function() {
            Swal.close();
            Swal.fire('Error', 'Gagal generate invoice', 'error');
        }
    });
}

// Format number
function formatNumber(num) {
    return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}
</script>
