<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Excel Generator Library
 * Requires: PhpSpreadsheet library
 */
class Excel_generator {
    
    protected $CI;
    
    public function __construct() {
        $this->CI =& get_instance();
        
        // Load Composer autoload if using PhpSpreadsheet
        if (file_exists(FCPATH . 'vendor/autoload.php')) {
            require_once FCPATH . 'vendor/autoload.php';
        }
    }
    
    /**
     * Generate Excel for Craddle V2 Report
     */
    public function generate_craddle_v2($data, $filename = 'craddle_v2_report') {
        
        if (class_exists('\PhpOffice\PhpSpreadsheet\Spreadsheet')) {
            $this->generate_craddle_v2_phpspreadsheet($data, $filename);
        } else {
            $this->generate_craddle_v2_csv($data, $filename);
        }
    }
    
    /**
     * Generate Excel for FPV Calculator Report
     */
    public function generate_fpv($data, $filename = 'fpv_calculator_report') {
        
        if (class_exists('\PhpOffice\PhpSpreadsheet\Spreadsheet')) {
            $this->generate_fpv_phpspreadsheet($data, $filename);
        } else {
            $this->generate_fpv_csv($data, $filename);
        }
    }
    
    /**
     * Generate Craddle V2 using PhpSpreadsheet
     */
    private function generate_craddle_v2_phpspreadsheet($data, $filename) {
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        // Header
        $sheet->setCellValue('A1', 'No');
        $sheet->setCellValue('B1', 'Date');
        $sheet->setCellValue('C1', 'Customer');
        $sheet->setCellValue('D1', 'Unit');
        $sheet->setCellValue('E1', 'Delivery Time');
        $sheet->setCellValue('F1', 'Pickup Time');
        $sheet->setCellValue('G1', 'Pressure In');
        $sheet->setCellValue('H1', 'Pressure Out');
        $sheet->setCellValue('I1', 'SM3');
        $sheet->setCellValue('J1', 'Price/SM3');
        $sheet->setCellValue('K1', 'Total');
        $sheet->setCellValue('L1', 'Created By');
        
        // Style header
        $sheet->getStyle('A1:L1')->getFont()->setBold(true);
        $sheet->getStyle('A1:L1')->getFill()
              ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
              ->getStartColor()->setARGB('FFE0E0E0');
        
        // Data
        $row = 2;
        $no = 1;
        $total_sm3 = 0;
        $total_rupiah = 0;
        foreach ($data as $item) {
            $sheet->setCellValue('A' . $row, $no++);
            $sheet->setCellValue('B' . $row, date('d/m/Y', strtotime($item['tanggal'])));
            $sheet->setCellValue('C' . $row, $item['customer_name']);
            $sheet->setCellValue('D' . $row, $item['no_unit']);
            $sheet->setCellValue('E' . $row, date('H:i', strtotime($item['jam_kirim'])));
            $sheet->setCellValue('F' . $row, date('H:i', strtotime($item['jam_ambil'])));
            $sheet->setCellValue('G' . $row, $item['tekanan_kirim']);
            $sheet->setCellValue('H' . $row, $item['tekanan_ambil']);
            $sheet->setCellValue('I' . $row, $item['sm3']);
            $sheet->setCellValue('J' . $row, $item['harga_per_sm3']);
            $sheet->setCellValue('K' . $row, $item['total_rupiah']);
            $sheet->setCellValue('L' . $row, $item['created_by']);
            $total_sm3 += $item['sm3'];
            $total_rupiah += $item['total_rupiah'];
            $row++;
        }
        
        // Total
        $sheet->setCellValue('H' . $row, 'TOTAL:');
        $sheet->setCellValue('I' . $row, $total_sm3);
        $sheet->setCellValue('K' . $row, $total_rupiah);
        $sheet->getStyle('H' . $row . ':K' . $row)->getFont()->setBold(true);
        
        // Auto size columns
        foreach (range('A', 'L') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        
        // Output
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '.xlsx"');
        header('Cache-Control: max-age=0');
        
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }
    
    /**
     * Generate FPV using PhpSpreadsheet
     */
    private function generate_fpv_phpspreadsheet($data, $filename) {
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        // Header
        $headers = ['No', 'Date', 'Temperature', 'Pressure', 'Volume', 'SG', 'CO2', 'N2', 'SM3 Result', 'Created By'];
        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . '1', $header);
            $col++;
        }
        
        // Style header
        $sheet->getStyle('A1:J1')->getFont()->setBold(true);
        $sheet->getStyle('A1:J1')->getFill()
              ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
              ->getStartColor()->setARGB('FFE0E0E0');
        
        // Data
        $row = 2;
        $no = 1;
        foreach ($data as $item) {
            $sheet->setCellValue('A' . $row, $no++);
            $sheet->setCellValue('B' . $row, date('d/m/Y', strtotime($item['tanggal'])));
            $sheet->setCellValue('C' . $row, $item['temperature']);
            $sheet->setCellValue('D' . $row, $item['pressure']);
            $sheet->setCellValue('E' . $row, $item['tube_volume']);
            $sheet->setCellValue('F' . $row, $item['specific_gravity']);
            $sheet->setCellValue('G' . $row, $item['co2_content']);
            $sheet->setCellValue('H' . $row, $item['n2_content']);
            $sheet->setCellValue('I' . $row, $item['sm3_result']);
            $sheet->setCellValue('J' . $row, $item['created_by']);
            $row++;
        }
        
        // Auto size columns
        foreach (range('A', 'J') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        
        // Output
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '.xlsx"');
        header('Cache-Control: max-age=0');
        
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }
    
    /**
     * Generate Craddle V2 CSV (fallback)
     */
    private function generate_craddle_v2_csv($data, $filename) {
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '.csv"');
        
        $output = fopen('php://output', 'w');
        
        // Header
        fputcsv($output, ['No', 'Date', 'Customer', 'Unit', 'Delivery Time', 'Pickup Time', 'Pressure In', 'Pressure Out', 'SM3', 'Price/SM3', 'Total', 'Created By']);
        
        // Data
        $no = 1;
        foreach ($data as $row) {
            fputcsv($output, [
                $no++,
                date('d/m/Y', strtotime($row['tanggal'])),
                $row['customer_name'],
                $row['no_unit'],
                date('H:i', strtotime($row['jam_kirim'])),
                date('H:i', strtotime($row['jam_ambil'])),
                $row['tekanan_kirim'],
                $row['tekanan_ambil'],
                $row['sm3'],
                $row['harga_per_sm3'],
                $row['total_rupiah'],
                $row['created_by']
            ]);
        }
        
        fclose($output);
        exit;
    }
    
    /**
     * Generate FPV CSV (fallback)
     */
    private function generate_fpv_csv($data, $filename) {
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '.csv"');
        
        $output = fopen('php://output', 'w');
        
        // Header
        fputcsv($output, ['No', 'Date', 'Temperature', 'Pressure', 'Volume', 'SG', 'CO2', 'N2', 'SM3 Result', 'Created By']);
        
        // Data
        $no = 1;
        foreach ($data as $row) {
            fputcsv($output, [
                $no++,
                date('d/m/Y', strtotime($row['tanggal'])),
                $row['temperature'],
                $row['pressure'],
                $row['tube_volume'],
                $row['specific_gravity'],
                $row['co2_content'],
                $row['n2_content'],
                $row['sm3_result'],
                $row['created_by']
            ]);
        }
        
        fclose($output);
        exit;
    }
}
