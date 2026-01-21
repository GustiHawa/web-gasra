<style>
.form-premium {
    background: white;
    border-radius: 15px;
    box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
    padding: 2rem;
}

.section-header {
    border-left: 4px solid #2563eb;
    padding-left: 1rem;
    margin-bottom: 1.5rem;
}

.section-title {
    font-weight: 700;
    color: #2c3e50;
    margin: 0;
}

.calculator-box {
    background: linear-gradient(135deg, #f8f9fc, #e9ecef);
    border-radius: 12px;
    padding: 1.5rem;
    margin-top: 1rem;
}

.alert-token {
    padding: 1rem;
    border-radius: 10px;
    margin-bottom: 1rem;
}

.alert-token.critical {
    background: linear-gradient(135deg, rgba(231, 74, 59, 0.1), rgba(231, 74, 59, 0.05));
    border-left: 4px solid #e74a3b;
}

.alert-token.warning {
    background: linear-gradient(135deg, rgba(246, 194, 62, 0.1), rgba(246, 194, 62, 0.05));
    border-left: 4px solid #f6c23e;
}

.alert-token.success {
    background: linear-gradient(135deg, rgba(28, 200, 138, 0.1), rgba(28, 200, 138, 0.05));
    border-left: 4px solid #1cc88a;
}
</style>

<!-- Content Wrapper -->
<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">
        
        <!-- Page Heading -->
        <div class="container-fluid">
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800">
                    <i class="fas fa-truck"></i> Form Pengiriman Baru
                </h1>
                <a href="<?= base_url('transaction') ?>" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>

        <div class="container-fluid">
            <form id="form-pengiriman" method="POST" action="<?= base_url('transaction/save_pengiriman') ?>">
                
                <!-- Customer Information -->
                <div class="form-premium mb-4">
                    <div class="section-header">
                        <h5 class="section-title">
                            <i class="fas fa-user-tie"></i> Informasi Customer
                        </h5>
                    </div>

                    <!-- Token Aging Alert -->
                    <div id="token-aging-alert" style="display: none;">
                        <!-- Will be populated by JavaScript -->
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="id_customer">Customer <span class="text-danger">*</span></label>
                                <select class="form-control select2" id="id_customer" name="id_customer" required>
                                    <option value="">-- Pilih Customer --</option>
                                    <?php foreach($customers as $c): ?>
                                    <option value="<?= $c['id_customer'] ?>" 
                                            data-zona="<?= $c['zona'] ?>"
                                            data-kota="<?= $c['kota'] ?>"
                                            data-alamat="<?= $c['alamat'] ?>"
                                            data-payment="<?= $c['payment_terms'] ?>"
                                            data-aging="<?= $c['token_aging'] ?>"
                                            data-outstanding="<?= $c['current_outstanding'] ?>"
                                            data-credit="<?= $c['credit_limit'] ?>"
                                            data-jenis-rack="<?= $c['kereta'] ?>">
                                        <?= $c['nama_customer'] ?> - <?= $c['zona'] ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Zona / Kota</label>
                                <input type="text" class="form-control" id="display_zona" readonly>
                                <input type="hidden" name="zona" id="zona">
                                <input type="hidden" name="kota" id="kota">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Alamat Pengiriman</label>
                                <textarea class="form-control" id="display_alamat" rows="2" readonly></textarea>
                                <input type="hidden" name="alamat" id="alamat">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Payment Terms</label>
                                <input type="text" class="form-control" id="display_payment" readonly>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Token Aging</label>
                                <span id="display_aging" class="form-control" style="border: none; background: #f8f9fc;"></span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Outstanding</label>
                                <input type="text" class="form-control" id="display_outstanding" readonly>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Rack Information -->
                <div class="form-premium mb-4">
                    <div class="section-header">
                        <h5 class="section-title">
                            <i class="fas fa-box"></i> Informasi Rack
                        </h5>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="id_rack">Pilih Rack <span class="text-danger">*</span></label>
                                <select class="form-control" id="id_rack" name="id_rack" required>
                                    <option value="">-- Pilih Rack --</option>
                                </select>
                                <small class="text-muted">Hanya rack TERSEDIA yang ditampilkan</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Nomor Rack</label>
                                <input type="text" class="form-control" id="display_no_rack" readonly>
                                <input type="hidden" name="no_rack" id="no_rack">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Jenis Rack</label>
                                <input type="text" class="form-control" id="display_jenis_rack" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Kapasitas (m³)</label>
                                <input type="text" class="form-control" id="display_kapasitas" readonly>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Tekanan Terakhir (bar)</label>
                                <input type="text" class="form-control" id="display_tekanan_terakhir" readonly>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Est. Volume (Sm³)</label>
                                <input type="text" class="form-control" id="display_volume_estimated" readonly>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Delivery Information -->
                <div class="form-premium mb-4">
                    <div class="section-header">
                        <h5 class="section-title">
                            <i class="fas fa-shipping-fast"></i> Informasi Pengiriman
                        </h5>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="tanggal">Tanggal Kirim <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="tanggal" name="tanggal" 
                                       value="<?= date('Y-m-d') ?>" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="jam_kirim">Jam Kirim <span class="text-danger">*</span></label>
                                <input type="time" class="form-control" id="jam_kirim" name="jam_kirim" 
                                       value="<?= date('H:i') ?>" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="nama_driver">Nama Driver</label>
                                <input type="text" class="form-control" id="nama_driver" name="nama_driver">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="no_polisi">Nomor Polisi</label>
                                <input type="text" class="form-control" id="no_polisi" name="no_polisi" placeholder="B 1234 XYZ">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="status_pengiriman">Status</label>
                                <select class="form-control" id="status_pengiriman" name="status_pengiriman">
                                    <option value="SCHEDULED">SCHEDULED</option>
                                    <option value="ON_DELIVERY">ON DELIVERY</option>
                                    <option value="DELIVERED">DELIVERED</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Volume Calculator -->
                <div class="form-premium mb-4">
                    <div class="section-header">
                        <h5 class="section-title">
                            <i class="fas fa-calculator"></i> Kalkulator Volume SM³
                        </h5>
                    </div>

                    <div class="calculator-box">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Mode Perhitungan</label>
                                    <select class="form-control" id="calc_mode" name="calc_mode">
                                        <option value="FPV">FPV (From Pressure & Volume)</option>
                                        <option value="RR">RR (Rack Return)</option>
                                        <option value="RC">RC (Rack Check)</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3" id="field_tekanan">
                                <div class="form-group">
                                    <label>Tekanan Kirim (bar) <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="tekanan_kirim" name="tekanan_kirim" 
                                           step="0.01" min="0" value="0">
                                </div>
                            </div>
                            <div class="col-md-3" id="field_volume">
                                <div class="form-group">
                                    <label>Volume (m³)</label>
                                    <input type="number" class="form-control" id="volume_m3" name="volume_m3" 
                                           step="0.01" min="0" value="0">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <label>&nbsp;</label>
                                <button type="button" class="btn btn-primary btn-block" onclick="calculateSM3()">
                                    <i class="fas fa-calculator"></i> Hitung SM³
                                </button>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-12">
                                <div class="alert alert-info">
                                    <h5><i class="fas fa-fire"></i> Hasil Perhitungan:</h5>
                                    <h3 class="mb-0" id="result_sm3">0.00 Sm³</h3>
                                    <input type="hidden" name="sm3" id="sm3" value="0">
                                    <input type="hidden" name="volume_sm3_flowmeter" id="volume_sm3_flowmeter" value="0">
                                    <input type="hidden" name="volume_sm3_final" id="volume_sm3_final" value="0">
                                    <small class="text-muted" id="calc_formula"></small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Biaya -->
                <div class="form-premium mb-4">
                    <div class="section-header">
                        <h5 class="section-title">
                            <i class="fas fa-money-bill"></i> Biaya & Keterangan
                        </h5>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="biaya_kirim">Biaya Kirim (Rp)</label>
                                <input type="number" class="form-control" id="biaya_kirim" name="biaya_kirim" 
                                       value="0" step="1000" min="0">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Harga Gas /Sm³ (Rp)</label>
                                <input type="number" class="form-control" id="harga_gas" name="harga_gas" 
                                       value="15000" readonly>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Total Biaya (Rp)</label>
                                <input type="text" class="form-control" id="total_biaya_display" readonly>
                                <input type="hidden" name="total_biaya" id="total_biaya" value="0">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="keterangan">Keterangan</label>
                                <textarea class="form-control" id="keterangan" name="keterangan" rows="3"></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="form-premium">
                    <div class="row">
                        <div class="col-md-12 text-right">
                            <a href="<?= base_url('transaction') ?>" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-primary" id="btn-submit">
                                <i class="fas fa-save"></i> Simpan Pengiriman
                            </button>
                        </div>
                    </div>
                </div>

            </form>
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

    // Load racks on page load (all available racks)
    loadAvailableRacks();

    // Customer change event
    $('#id_customer').on('change', function() {
        const selectedOption = $(this).find('option:selected');
        if ($(this).val()) {
            // Populate customer info
            $('#zona').val(selectedOption.data('zona'));
            $('#kota').val(selectedOption.data('kota'));
            $('#alamat').val(selectedOption.data('alamat'));
            $('#display_zona').val(selectedOption.data('zona') + ' / ' + selectedOption.data('kota'));
            $('#display_alamat').val(selectedOption.data('alamat'));
            $('#display_payment').val(selectedOption.data('payment'));
            $('#display_outstanding').val('Rp ' + formatNumber(selectedOption.data('outstanding')));
            
            // Display token aging with badge
            const aging = selectedOption.data('aging');
            let agingBadge = '';
            let agingClass = '';
            if (aging === 'LUNAS') {
                agingBadge = '<span class="badge badge-success">LUNAS</span>';
                agingClass = 'success';
            } else if (aging === 'TUNGGAK1') {
                agingBadge = '<span class="badge badge-warning">TUNGGAK 1</span>';
                agingClass = 'warning';
            } else if (aging === 'TUNGGAK2') {
                agingBadge = '<span class="badge badge-danger">TUNGGAK 2 - BLOCKED</span>';
                agingClass = 'critical';
            }
            $('#display_aging').html(agingBadge);

            // Show token aging alert
            showTokenAlert(aging, selectedOption.data('outstanding'), selectedOption.data('credit'));

            // Filter racks by jenis_rack (kereta)
            const jenisRack = selectedOption.data('jenis-rack') || 'RR';
            loadAvailableRacks(jenisRack);
        } else {
            // Clear all fields
            clearCustomerInfo();
            $('#token-aging-alert').hide();
        }
    });

    // Rack change event
    $('#id_rack').on('change', function() {
        const selectedOption = $(this).find('option:selected');
        if ($(this).val()) {
            $('#no_rack').val(selectedOption.data('no-rack'));
            $('#display_no_rack').val(selectedOption.data('no-rack'));
            $('#display_jenis_rack').val(selectedOption.data('jenis'));
            $('#display_kapasitas').val(selectedOption.data('kapasitas') + ' m³');
            $('#display_tekanan_terakhir').val(selectedOption.data('tekanan') + ' bar');
            $('#display_volume_estimated').val(selectedOption.data('volume-est') + ' Sm³');
            
            // Pre-fill calculator
            $('#volume_m3').val(selectedOption.data('kapasitas'));
            $('#tekanan_kirim').val(selectedOption.data('tekanan'));
        }
    });

    // Calculator mode change
    $('#calc_mode').on('change', function() {
        const mode = $(this).val();
        if (mode === 'FPV') {
            $('#field_tekanan').show();
            $('#field_volume').show();
        } else if (mode === 'RR' || mode === 'RC') {
            $('#field_tekanan').show();
            $('#field_volume').hide();
        }
    });

    // Auto calculate total biaya when SM³ or biaya_kirim changes
    $('#biaya_kirim, #sm3').on('input', function() {
        calculateTotalBiaya();
    });

    // Form validation before submit
    $('#form-pengiriman').on('submit', function(e) {
        const aging = $('#id_customer').find('option:selected').data('aging');
        if (aging === 'TUNGGAK2') {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Pengiriman Diblokir',
                text: 'Customer dengan status TUNGGAK2 tidak dapat melakukan pengiriman baru.',
                confirmButtonColor: '#e74a3b'
            });
            return false;
        }

        if (parseFloat($('#sm3').val()) === 0) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Volume SM³ Belum Dihitung',
                text: 'Silakan hitung volume SM³ terlebih dahulu.',
                confirmButtonColor: '#f6c23e'
            });
            return false;
        }
    });
});

// Load available racks
function loadAvailableRacks(jenisRack = null) {
    $.ajax({
        url: '<?= base_url("transaction/get_available_racks") ?>',
        type: 'GET',
        data: { jenis_rack: jenisRack },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                let options = '<option value="">-- Pilih Rack --</option>';
                response.data.forEach(function(rack) {
                    options += `<option value="${rack.id_rack}" 
                                        data-no-rack="${rack.no_rack}"
                                        data-jenis="${rack.jenis_rack}"
                                        data-kapasitas="${rack.kapasitas_m3}"
                                        data-tekanan="${rack.tekanan_terakhir}"
                                        data-volume-est="${rack.volume_sm3_estimated}">
                                    ${rack.no_rack} - ${rack.jenis_rack} (${rack.kapasitas_m3}m³)
                                </option>`;
                });
                $('#id_rack').html(options);
            }
        }
    });
}

// Calculate SM³
function calculateSM3() {
    const mode = $('#calc_mode').val();
    const tekanan = parseFloat($('#tekanan_kirim').val()) || 0;
    const volume = parseFloat($('#volume_m3').val()) || 0;

    if (tekanan === 0) {
        Swal.fire('Error', 'Tekanan kirim tidak boleh 0', 'error');
        return;
    }

    let sm3 = 0;
    let formula = '';

    if (mode === 'FPV') {
        // Formula: SM³ = Volume × (Tekanan ÷ 1.01325)
        sm3 = volume * (tekanan / 1.01325);
        formula = `SM³ = ${volume} m³ × (${tekanan} bar ÷ 1.01325) = ${sm3.toFixed(2)} Sm³`;
    } else if (mode === 'RR' || mode === 'RC') {
        // Simplified for RR/RC: Use rack capacity from selected rack
        const kapasitas = parseFloat($('#display_kapasitas').text()) || 0;
        sm3 = kapasitas * (tekanan / 1.01325);
        formula = `SM³ = ${kapasitas} m³ × (${tekanan} bar ÷ 1.01325) = ${sm3.toFixed(2)} Sm³`;
    }

    // Update results
    $('#result_sm3').text(sm3.toFixed(2) + ' Sm³');
    $('#calc_formula').text(formula);
    $('#sm3').val(sm3.toFixed(2));
    $('#volume_sm3_flowmeter').val(sm3.toFixed(2));
    $('#volume_sm3_final').val(sm3.toFixed(2));

    // Calculate total biaya
    calculateTotalBiaya();
}

// Calculate total biaya
function calculateTotalBiaya() {
    const sm3 = parseFloat($('#sm3').val()) || 0;
    const hargaGas = parseFloat($('#harga_gas').val()) || 0;
    const biayaKirim = parseFloat($('#biaya_kirim').val()) || 0;
    
    const totalBiaya = (sm3 * hargaGas) + biayaKirim;
    
    $('#total_biaya').val(totalBiaya);
    $('#total_biaya_display').val('Rp ' + formatNumber(totalBiaya));
}

// Show token alert
function showTokenAlert(aging, outstanding, creditLimit) {
    let html = '';
    if (aging === 'TUNGGAK2') {
        html = `
            <div class="alert-token critical">
                <h5 class="text-danger"><i class="fas fa-ban"></i> PENGIRIMAN DIBLOKIR!</h5>
                <p class="mb-0">Customer memiliki status <strong>TUNGGAK 2</strong>. Tidak dapat melakukan pengiriman baru sampai tunggakan diselesaikan.</p>
                <p class="mb-0"><strong>Outstanding:</strong> Rp ${formatNumber(outstanding)}</p>
            </div>
        `;
        $('#btn-submit').prop('disabled', true);
    } else if (aging === 'TUNGGAK1') {
        html = `
            <div class="alert-token warning">
                <h5 class="text-warning"><i class="fas fa-exclamation-triangle"></i> PERINGATAN PEMBAYARAN</h5>
                <p class="mb-0">Customer memiliki status <strong>TUNGGAK 1</strong>. Harap koordinasikan pembayaran secepatnya.</p>
                <p class="mb-0"><strong>Outstanding:</strong> Rp ${formatNumber(outstanding)}</p>
            </div>
        `;
        $('#btn-submit').prop('disabled', false);
    } else {
        html = `
            <div class="alert-token success">
                <h5 class="text-success"><i class="fas fa-check-circle"></i> STATUS PEMBAYARAN BAIK</h5>
                <p class="mb-0">Customer memiliki status <strong>LUNAS</strong>. Pengiriman dapat dilanjutkan.</p>
            </div>
        `;
        $('#btn-submit').prop('disabled', false);
    }
    $('#token-aging-alert').html(html).show();
}

// Clear customer info
function clearCustomerInfo() {
    $('#zona, #kota, #alamat, #display_zona, #display_alamat, #display_payment, #display_outstanding').val('');
    $('#display_aging').html('');
}

// Format number with thousand separator
function formatNumber(num) {
    return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}
</script>
