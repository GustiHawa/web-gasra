<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Craddle V2 Report - <?= $month ?></title>
    <style>
        @media print {
            .no-print { display: none; }
        }
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f0f0f0;
            font-weight: bold;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .total {
            font-weight: bold;
            background-color: #e0e0e0;
        }
        .no-print {
            margin: 20px 0;
            text-align: center;
        }
        .btn {
            padding: 10px 20px;
            margin: 0 5px;
            cursor: pointer;
            border: none;
            border-radius: 4px;
            font-size: 14px;
        }
        .btn-primary {
            background-color: #2563eb;
            color: white;
        }
        .btn-secondary {
            background-color: #6c757d;
            color: white;
        }
    </style>
</head>
<body>
    <div class="no-print">
        <button class="btn btn-primary" onclick="window.print()">🖨️ Print to PDF</button>
        <button class="btn btn-secondary" onclick="window.close()">✕ Close</button>
    </div>

    <div class="header">
        <h2>Craddle V2 Transaction Report</h2>
        <p>Period: <?= $month ? date('F Y', strtotime($month)) : 'All Time' ?></p>
        <p>Generated: <?= date('d F Y H:i:s') ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Date</th>
                <th>Customer</th>
                <th>Unit</th>
                <th>Delivery</th>
                <th>Pickup</th>
                <th>SM3</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($transactions)): ?>
                <?php $no = 1; $total_sm3 = 0; $total_rupiah = 0; ?>
                <?php foreach ($transactions as $row): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
                    <td><?= $row['customer_name'] ?></td>
                    <td><?= $row['no_unit'] ?></td>
                    <td style="text-align: right;"><?= number_format($row['tekanan_kirim'], 2) ?> bar</td>
                    <td style="text-align: right;"><?= number_format($row['tekanan_ambil'], 2) ?> bar</td>
                    <td style="text-align: right;"><?= number_format($row['sm3'], 2) ?></td>
                    <td style="text-align: right;">Rp <?= number_format($row['total_rupiah'], 0, ',', '.') ?></td>
                </tr>
                <?php $total_sm3 += $row['sm3']; ?>
                <?php $total_rupiah += $row['total_rupiah']; ?>
                <?php endforeach; ?>
                <tr class="total">
                    <td colspan="6" style="text-align: right;">TOTAL:</td>
                    <td style="text-align: right;"><?= number_format($total_sm3, 2) ?></td>
                    <td style="text-align: right;">Rp <?= number_format($total_rupiah, 0, ',', '.') ?></td>
                </tr>
            <?php else: ?>
                <tr>
                    <td colspan="8" style="text-align: center;">No data available</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
