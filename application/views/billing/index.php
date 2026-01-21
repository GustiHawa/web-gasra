<div class="container-fluid" style="margin-left:260px; max-width:calc(100vw - 260px);">
    <h1 class="mt-4 mb-3 font-weight-bold">Billing & Invoice</h1>
    <p>Halaman billing siap digunakan. Silakan pilih filter atau generate invoice bulanan.</p>
    <?php if (isset($invoices) && is_array($invoices) && count($invoices) > 0): ?>
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="thead-light">
                    <tr>
                        <th>Invoice</th>
                        <th>Customer</th>
                        <th>Periode</th>
                        <th>Total Tagihan</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($invoices as $inv): ?>
                    <tr>
                        <td><?= $inv['no_invoice'] ?? '-' ?></td>
                        <td><?= $inv['nama_customer'] ?? '-' ?></td>
                        <td><?= $inv['periode_bulan'] ?? '-' ?>/<?= $inv['periode_tahun'] ?? '-' ?></td>
                        <td><?= number_format($inv['total_tagihan'] ?? 0, 0, ',', '.') ?></td>
                        <td><?= $inv['status_payment'] ?? '-' ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-info">Tidak ada data invoice.</div>
    <?php endif; ?>
</div>
