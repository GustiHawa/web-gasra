<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property Craddle_v2_model $craddle_v2_model
 * @property Fpv_calculator_model $fpv_calculator_model
 * @property Pdf_generator $pdf_generator
 * @property Excel_generator $excel_generator
 */
class Report extends Admin_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('craddle_v2_model');
        $this->load->model('fpv_calculator_model');
        $this->load->library('pdf_generator');
        $this->load->library('excel_generator');
    }
    
    public function index() {
        $data['title'] = 'Export Reports';
        
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('report/index', $data);
        $this->load->view('templates/footer');
    }
    
    public function craddle_v2_pdf() {
        $month = $this->input->get('month');
        $data['transactions'] = $this->craddle_v2_model->get_filtered($month);
        $data['month'] = $month;
        
        // Load view for browser print to PDF
        $this->load->view('report/craddle_v2_pdf', $data);
    }
    
    public function craddle_v2_excel() {
        $month = $this->input->get('month');
        $transactions = $this->craddle_v2_model->get_filtered($month);
        
        // Generate CSV file
        $filename = 'Craddle_V2_Report_' . date('YmdHis') . '.csv';
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        $output = fopen('php://output', 'w');
        
        // UTF-8 BOM for Excel compatibility
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        // Header
        fputcsv($output, ['No', 'Date', 'Customer', 'Unit', 'Delivery Time', 'Pickup Time', 'Pressure In', 'Pressure Out', 'SM3', 'Price/SM3', 'Total', 'Created By']);
        
        // Data
        $no = 1;
        $total_sm3 = 0;
        $total_rupiah = 0;
        foreach ($transactions as $item) {
            fputcsv($output, [
                $no++,
                date('d/m/Y', strtotime($item['tanggal'])),
                $item['customer_name'],
                $item['no_unit'],
                date('H:i', strtotime($item['jam_kirim'])),
                date('H:i', strtotime($item['jam_ambil'])),
                $item['tekanan_kirim'],
                $item['tekanan_ambil'],
                $item['sm3'],
                $item['harga_per_sm3'],
                $item['total_rupiah'],
                $item['created_by']
            ]);
            $total_sm3 += $item['sm3'];
            $total_rupiah += $item['total_rupiah'];
        }
        
        // Total
        fputcsv($output, ['', '', '', '', '', '', '', 'TOTAL:', $total_sm3, '', $total_rupiah, '']);
        
        fclose($output);
    }
    
    public function fpv_pdf() {
        $month = $this->input->get('month');
        $data['calculations'] = $this->fpv_calculator_model->get_filtered($month);
        $data['month'] = $month;
        
        // Load view for browser print to PDF
        $this->load->view('report/fpv_pdf', $data);
    }
    
    public function fpv_excel() {
        $month = $this->input->get('month');
        $calculations = $this->fpv_calculator_model->get_filtered($month);
        
        // Generate CSV file
        $filename = 'FPV_Calculator_Report_' . date('YmdHis') . '.csv';
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        $output = fopen('php://output', 'w');
        
        // UTF-8 BOM for Excel compatibility
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        // Header
        fputcsv($output, ['No', 'Date', 'Pressure (bar)', 'Temperature (°C)', 'Tube Volume (L)', 'Specific Gravity', 'CO2 Content', 'N2 Content', 'SM3 Result', 'Created By']);
        
        // Data
        $no = 1;
        $total_sm3 = 0;
        foreach ($calculations as $item) {
            fputcsv($output, [
                $no++,
                date('d/m/Y H:i', strtotime($item['tanggal'])),
                number_format($item['pressure'], 2, '.', ''),
                number_format($item['temperature'], 2, '.', ''),
                number_format($item['tube_volume'], 2, '.', ''),
                number_format($item['specific_gravity'], 4, '.', ''),
                number_format($item['co2_content'], 4, '.', ''),
                number_format($item['n2_content'], 4, '.', ''),
                number_format($item['sm3_result'], 2, '.', ''),
                $item['created_by']
            ]);
            $total_sm3 += $item['sm3_result'];
        }
        
        // Total
        fputcsv($output, ['', '', '', '', '', '', '', 'TOTAL:', number_format($total_sm3, 2, '.', ''), '']);
        
        fclose($output);
    }
    
    public function tabung_siluman() {
        $data['title'] = 'Report Tabung Siluman';
        $data['siluman_data'] = $this->get_tabung_siluman_data();
        
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('report/tabung_siluman', $data);
        $this->load->view('templates/footer');
    }
    
    private function get_tabung_siluman_data() {
        // Menggunakan stored procedure untuk deteksi tabung siluman
        $sql = "{CALL sp_detect_tabung_siluman()}";
        $query = $this->db->query($sql);
        
        if ($query) {
            return $query->result_array();
        }
        return [];
    }
}
