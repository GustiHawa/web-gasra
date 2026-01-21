<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>FPV Calculator Report - <?= $month ?></title>
    <style>
        @media print {
            .no-print { display: none; }
        }
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            margin: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #000;
            padding: 6px;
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
        .number {
            text-align: right;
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
        <h2>FPV Calculator Report</h2>
        <p>Period: <?= $month ? date('F Y', strtotime($month)) : 'All Time' ?></p>
        <p>Generated: <?= date('d F Y H:i:s') ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Date</th>
                <th>Temp (°C)</th>
                <th>Pressure (bar)</th>
                <th>Volume (L)</th>
                <th>SG</th>
                <th>CO₂</th>
                <th>N₂</th>
                <th>SM³ Result</th>
                <th>Created By</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($calculations)): ?>
                <?php $no = 1; ?>
                <?php foreach ($calculations as $row): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
                    <td class="number"><?= number_format($row['temperature'], 2) ?></td>
                    <td class="number"><?= number_format($row['pressure'], 2) ?></td>
                    <td class="number"><?= number_format($row['tube_volume'], 2) ?></td>
                    <td class="number"><?= number_format($row['specific_gravity'], 4) ?></td>
                    <td class="number"><?= number_format($row['co2_content'], 4) ?></td>
                    <td class="number"><?= number_format($row['n2_content'], 4) ?></td>
                    <td class="number"><strong><?= number_format($row['sm3_result'], 4) ?></strong></td>
                    <td><?= $row['created_by'] ?></td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="10" style="text-align: center;">No data available</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
