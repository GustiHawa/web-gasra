<style>
.form-premium {
    background: white;
    border-radius: 15px;
    box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
    padding: 2rem;
}

.section-header {
    border-left: 4px solid #1cc88a;
    padding-left: 1rem;
    margin-bottom: 1.5rem;
}

.section-title {
    font-weight: 700;
    color: #2c3e50;
    margin: 0;
}

.info-card {
    background: linear-gradient(135deg, #f8f9fc, #e9ecef);
    border-radius: 12px;
    padding: 1.5rem;
    margin-bottom: 1rem;
}

.sm3-comparison {
    background: white;
    border: 2px solid #e9ecef;
    border-radius: 12px;
    padding: 1.5rem;
    margin-top: 1rem;
}

.volume-box {
    text-align: center;
    padding: 1rem;
    border-radius: 10px;
    background: linear-gradient(135deg, #2563eb, #1e3a8a);
    color: white;
}

.volume-box h3 {
    margin: 0;
    font-weight: 800;
}

.volume-box small {
    opacity: 0.9;
}
</style>

<!-- Content Wrapper -->
<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">
        
        <!-- Page Heading -->
        <div class="container-fluid">
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800">
                    <i class="fas fa-box"></i> Form Pengambilan Rack
                </h1>
                <a href="<?= base_url('transaction') ?>" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>

        <div class="container-fluid">
            <form id="form-pengambilan" method="POST" action="<?= base_url('transaction/process_pickup') ?>">
                
                <!-- Select Delivery Transaction -->
                <div class="form-premium mb-4">
                    <div class="section-header">
                        <h5 class="section-title">
                            <i class="fas fa-search"></i> Cari Transaksi Pengiriman
                        </h5>
                    </div>

                    <div class="row">
                        <div class="col-md-8">
                            <div class="form-group">
                                <label for="id_transaksi">Nomor Transaksi / Customer <span class="text-danger">*</span></label>
                                <select class="form-control select2" id="id_transaksi" name="id_transaksi" required>
                                    <option value="">-- Pilih Transaksi --</option>
                                    <?php foreach($active_deliveries as $d): ?>
                                    <option value="<?= $d['id_transaksi'] ?>"
                                            data-customer="<?= $d['nama_customer'] ?>"
                                            data-no-rack="<?= $d['no_rack'] ?>"
                                            data-jenis-rack="<?= $d['jenis_rack'] ?>"
                                            data-tanggal-kirim="<?= $d['tanggal'] ?>"
                                            data-jam-kirim="<?= $d['jam_kirim'] ?>"
                                            data-tekanan-kirim="<?= $d['tekanan_kirim'] ?>"
                                            data-volume-kirim="<?= $d['sm3'] ?>"
                                            data-alamat="<?= $d['alamat'] ?>">
                                        <?= $d['nomor_transaksi'] ?> - <?= $d['nama_customer'] ?> - Rack: <?= $d['no_rack'] ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                                <small class="text-muted">Hanya menampilkan pengiriman dengan status ON_DELIVERY atau DI_CUSTOMER</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Status Transaksi</label>
                                <input type="text" class="form-control" value="AKTIF" readonly style="background: #d4edda; border-color: #c3e6cb; color: #155724; font-weight: 600;">
                            </div>
                        </div>
                    </div>

                    <!-- Delivery Info (Shown after selection) -->
                    <div id="delivery-info" style="display: none;">
                        <div class="info-card">
                            <h6 class="text-primary mb-3"><i class="fas fa-info-circle"></i> Informasi Pengiriman</h6>
                            <div class="row">
                                <div class="col-md-4">
                                    <p class="mb-2"><strong>Customer:</strong><br><span id="info_customer"></span></p>
                                    <p class="mb-2"><strong>Alamat:</strong><br><span id="info_alamat"></span></p>
                                </div>
                                <div class="col-md-4">
                                    <p class="mb-2"><strong>Nomor Rack:</strong><br><span id="info_no_rack"></span></p>
                                    <p class="mb-2"><strong>Jenis Rack:</strong><br><span id="info_jenis_rack"></span></p>
                                </div>
                                <div class="col-md-4">
                                    <p class="mb-2"><strong>Tanggal Kirim:</strong><br><span id="info_tanggal_kirim"></span></p>
                                    <p class="mb-2"><strong>Jam Kirim:</strong><br><span id="info_jam_kirim"></span></p>
                                    <p class="mb-2"><strong>Volume Kirim:</strong><br><span id="info_volume_kirim"></span></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pickup Information -->
                <div class="form-premium mb-4">
                    <div class="section-header">
                        <h5 class="section-title">
                            <i class="fas fa-calendar-check"></i> Data Pengambilan
                        </h5>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="tanggal_serah_terima">Tanggal Pengambilan <span class="text-danger">*</span></label>
                                <input type="datetime-local" class="form-control" id="tanggal_serah_terima" 
                                       name="tanggal_serah_terima" value="<?= date('Y-m-d\TH:i') ?>" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="nama_penerima">Nama Penerima</label>
                                <input type="text" class="form-control" id="nama_penerima" name="nama_penerima">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="jabatan_penerima">Jabatan</label>
                                <input type="text" class="form-control" id="jabatan_penerima" name="jabatan_penerima">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Volume Measurement -->
                <div class="form-premium mb-4">
                    <div class="section-header">
                        <h5 class="section-title">
                            <i class="fas fa-ruler"></i> Pengukuran Volume Sisa
                        </h5>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="tekanan_serah_terima">Tekanan Sisa (bar) <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="tekanan_serah_terima" 
                                       name="tekanan_serah_terima" step="0.01" min="0" required>
                                <small class="text-muted">Tekanan rack saat diambil dari customer</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="volume_m3_sisa">Volume Rack (m³)</label>
                                <input type="number" class="form-control" id="volume_m3_sisa" 
                                       name="volume_m3_sisa" step="0.01" readonly>
                                <small class="text-muted">Auto-filled dari data rack</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label>&nbsp;</label>
                            <button type="button" class="btn btn-primary btn-block" onclick="calculateFinalVolume()">
                                <i class="fas fa-calculator"></i> Hitung Volume Terpakai
                            </button>
                        </div>
                    </div>

                    <!-- Volume Comparison -->
                    <div class="sm3-comparison" id="volume-comparison" style="display: none;">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="volume-box" style="background: linear-gradient(135deg, #1cc88a, #13855c);">
                                    <small>Volume Kirim (Sm³)</small>
                                    <h3 id="volume_kirim_display">0.00</h3>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="volume-box" style="background: linear-gradient(135deg, #f6c23e, #dda20a);">
                                    <small>Volume Sisa (Sm³)</small>
                                    <h3 id="volume_sisa_display">0.00</h3>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="volume-box" style="background: linear-gradient(135deg, #2563eb, #1e3a8a);">
                                    <small>Volume Terpakai (Sm³)</small>
                                    <h3 id="volume_terpakai_display">0.00</h3>
                                </div>
                            </div>
                        </div>
                        
                        <input type="hidden" name="volume_sm3_final" id="volume_sm3_final" value="0">
                        
                        <div class="alert alert-info mt-3 mb-0">
                            <small><strong>Formula:</strong> Volume Terpakai = Volume Kirim - Volume Sisa</small>
                        </div>
                    </div>
                </div>

                <!-- Condition & Notes -->
                <div class="form-premium mb-4">
                    <div class="section-header">
                        <h5 class="section-title">
                            <i class="fas fa-clipboard-check"></i> Kondisi & Keterangan
                        </h5>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="kondisi_rack">Kondisi Rack</label>
                                <select class="form-control" id="kondisi_rack" name="kondisi_rack">
                                    <option value="BAIK">BAIK - Tidak Ada Kerusakan</option>
                                    <option value="MINOR_DAMAGE">MINOR DAMAGE - Kerusakan Kecil</option>
                                    <option value="MAJOR_DAMAGE">MAJOR DAMAGE - Kerusakan Berat</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="status_rack_return">Status Return</label>
                                <select class="form-control" id="status_rack_return" name="status_rack_return">
                                    <option value="TERSEDIA">TERSEDIA - Siap Pakai Ulang</option>
                                    <option value="FILLING">FILLING - Perlu Diisi</option>
                                    <option value="MAINTENANCE">MAINTENANCE - Perlu Perbaikan</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="keterangan">Keterangan Pengambilan</label>
                                <textarea class="form-control" id="keterangan" name="keterangan" rows="3" 
                                          placeholder="Catatan kondisi rack, kendala, atau informasi tambahan..."></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="konfirmasi_pengambilan" required>
                                <label class="custom-control-label" for="konfirmasi_pengambilan">
                                    <strong>Saya mengkonfirmasi bahwa data pengukuran sudah benar dan rack telah diterima kembali</strong>
                                </label>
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
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-check-circle"></i> Proses Pengambilan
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
        width: '100%',
        placeholder: '-- Cari nomor transaksi atau nama customer --'
    });

    // Transaction change event
    $('#id_transaksi').on('change', function() {
        const selectedOption = $(this).find('option:selected');
        if ($(this).val()) {
            // Show delivery info
            $('#info_customer').text(selectedOption.data('customer'));
            $('#info_alamat').text(selectedOption.data('alamat'));
            $('#info_no_rack').html('<span class="badge badge-secondary">' + selectedOption.data('no-rack') + '</span>');
            $('#info_jenis_rack').html('<span class="badge badge-info">' + selectedOption.data('jenis-rack') + '</span>');
            $('#info_tanggal_kirim').text(formatDate(selectedOption.data('tanggal-kirim')));
            $('#info_jam_kirim').text(selectedOption.data('jam-kirim'));
            $('#info_volume_kirim').html('<strong class="text-success">' + selectedOption.data('volume-kirim') + ' Sm³</strong>');
            
            // Store volume kirim for calculation
            $('#volume_kirim_display').text(Number(selectedOption.data('volume-kirim')).toFixed(2));
            
            // Get rack capacity (you may need to add this in backend)
            // For now, we'll use a default based on jenis_rack
            const jenisRack = selectedOption.data('jenis-rack');
            let kapasitas = 0.25; // Default for RR
            if (jenisRack === 'RC') kapasitas = 0.30;
            else if (jenisRack === 'FPV') kapasitas = 0.35;
            
            $('#volume_m3_sisa').val(kapasitas);
            
            $('#delivery-info').slideDown();
        } else {
            $('#delivery-info').slideUp();
            $('#volume-comparison').slideUp();
        }
    });
});

// Calculate final volume (volume used by customer)
function calculateFinalVolume() {
    const volumeKirim = parseFloat($('#volume_kirim_display').text()) || 0;
    const tekananSisa = parseFloat($('#tekanan_serah_terima').val()) || 0;
    const volumeRack = parseFloat($('#volume_m3_sisa').val()) || 0;

    if (tekananSisa === 0 || volumeRack === 0) {
        Swal.fire({
            icon: 'error',
            title: 'Data Tidak Lengkap',
            text: 'Mohon isi tekanan sisa dan pastikan volume rack terisi.'
        });
        return;
    }

    // Calculate SM³ sisa using same formula
    const volumeSisa = volumeRack * (tekananSisa / 1.01325);
    const volumeTerpakai = volumeKirim - volumeSisa;

    if (volumeTerpakai < 0) {
        Swal.fire({
            icon: 'warning',
            title: 'Perhitungan Tidak Valid',
            text: 'Volume sisa lebih besar dari volume kirim. Mohon periksa kembali pengukuran.'
        });
        return;
    }

    // Display results
    $('#volume_sisa_display').text(volumeSisa.toFixed(2));
    $('#volume_terpakai_display').text(volumeTerpakai.toFixed(2));
    $('#volume_sm3_final').val(volumeTerpakai.toFixed(2));
    
    $('#volume-comparison').slideDown();

    // Show success message
    Swal.fire({
        icon: 'success',
        title: 'Perhitungan Berhasil',
        html: `
            <p><strong>Volume Terpakai:</strong> ${volumeTerpakai.toFixed(2)} Sm³</p>
            <p><small>Volume ini akan tercatat sebagai volume konsumsi customer</small></p>
        `,
        confirmButtonColor: '#1cc88a'
    });
}

// Format date
function formatDate(dateString) {
    const date = new Date(dateString);
    const options = { year: 'numeric', month: 'long', day: 'numeric' };
    return date.toLocaleDateString('id-ID', options);
}

// Form validation before submit
$('#form-pengambilan').on('submit', function(e) {
    const volumeFinal = parseFloat($('#volume_sm3_final').val()) || 0;
    
    if (volumeFinal === 0) {
        e.preventDefault();
        Swal.fire({
            icon: 'warning',
            title: 'Volume Belum Dihitung',
            text: 'Silakan hitung volume terpakai terlebih dahulu.',
            confirmButtonColor: '#f6c23e'
        });
        return false;
    }

    if (!$('#konfirmasi_pengambilan').is(':checked')) {
        e.preventDefault();
        Swal.fire({
            icon: 'warning',
            title: 'Konfirmasi Diperlukan',
            text: 'Mohon centang konfirmasi pengambilan.',
            confirmButtonColor: '#f6c23e'
        });
        return false;
    }
});
</script>
