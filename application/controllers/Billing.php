<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Controller untuk Billing & Invoice
 * Generate invoice bulanan berdasarkan akumulasi volume Sm³
 * 
 * @property Billing_model $billing_model
 * @property Master_model $master_model
 */
class Billing extends Admin_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('billing_model');
        $this->load->model('master_model');
    }
    
    /**
     * Halaman utama daftar invoice
     */
    public function index() {
        $data['title'] = 'Billing & Invoice';
        
        // Filter
        $filters = [
            'periode_bulan' => $this->input->get('periode_bulan') ?: date('n'),
            'periode_tahun' => $this->input->get('periode_tahun') ?: date('Y'),
            'id_customer' => $this->input->get('id_customer'),
            'status_payment' => $this->input->get('status_payment')
        ];
        
        $data['invoices'] = $this->billing_model->get_all_invoices($filters);
        $data['customers'] = $this->master_model->get_all_customers();
        $data['filters'] = $filters;
        
        // Summary
        $data['summary'] = $this->billing_model->get_summary($filters['periode_bulan'], $filters['periode_tahun']);
        
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('billing/index', $data);
        $this->load->view('templates/footer');
    }
    
    /**
     * Generate invoice untuk customer tertentu
     */
    public function generate_invoice() {
        header('Content-Type: application/json');
        
        $this->form_validation->set_rules('id_customer', 'Customer', 'required');
        $this->form_validation->set_rules('periode_bulan', 'Periode Bulan', 'required|numeric');
        $this->form_validation->set_rules('periode_tahun', 'Periode Tahun', 'required|numeric');
        
        if ($this->form_validation->run() == FALSE) {
            echo json_encode([
                'success' => false,
                'message' => strip_tags(validation_errors())
            ]);
            return;
        }
        
        try {
            $data = [
                'id_customer' => $this->input->post('id_customer'),
                'periode_bulan' => $this->input->post('periode_bulan'),
                'periode_tahun' => $this->input->post('periode_tahun'),
                'created_by' => $this->session->userdata('username') ?: 'Admin'
            ];
            
            // Call stored procedure
            $result = $this->billing_model->generate_invoice($data);
            
            if ($result && $result['status'] == 'SUCCESS') {
                echo json_encode([
                    'success' => true,
                    'message' => 'Invoice berhasil dibuat!',
                    'data' => $result
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => $result['message'] ?? 'Gagal membuat invoice'
                ]);
            }
            
        } catch (Exception $e) {
            log_message('error', 'Error generate invoice: ' . $e->getMessage());
            echo json_encode([
                'success' => false,
                'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()
            ]);
        }
    }
    
    /**
     * Generate invoice untuk semua customer (bulk)
     */
    public function generate_invoice_bulk() {
        header('Content-Type: application/json');
        
        $this->form_validation->set_rules('periode_bulan', 'Periode Bulan', 'required|numeric');
        $this->form_validation->set_rules('periode_tahun', 'Periode Tahun', 'required|numeric');
        
        if ($this->form_validation->run() == FALSE) {
            echo json_encode([
                'success' => false,
                'message' => strip_tags(validation_errors())
            ]);
            return;
        }
        
        try {
            $periode_bulan = $this->input->post('periode_bulan');
            $periode_tahun = $this->input->post('periode_tahun');
            $created_by = $this->session->userdata('username') ?: 'Admin';
            
            // Get all active customers
            $customers = $this->master_model->get_all_customers();
            
            $success_count = 0;
            $error_count = 0;
            $errors = [];
            
            foreach ($customers as $customer) {
                $data = [
                    'id_customer' => $customer['id_customer'],
                    'periode_bulan' => $periode_bulan,
                    'periode_tahun' => $periode_tahun,
                    'created_by' => $created_by
                ];
                
                $result = $this->billing_model->generate_invoice($data);
                
                if ($result && $result['status'] == 'SUCCESS') {
                    $success_count++;
                } else {
                    $error_count++;
                    $errors[] = $customer['nama_customer'] . ': ' . ($result['message'] ?? 'Unknown error');
                }
            }
            
            echo json_encode([
                'success' => $error_count == 0,
                'message' => "Berhasil: $success_count, Gagal: $error_count",
                'data' => [
                    'success_count' => $success_count,
                    'error_count' => $error_count,
                    'errors' => $errors
                ]
            ]);
            
        } catch (Exception $e) {
            log_message('error', 'Error generate invoice bulk: ' . $e->getMessage());
            echo json_encode([
                'success' => false,
                'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()
            ]);
        }
    }
    
    /**
     * Detail invoice
     */
    public function detail($id) {
        $data['title'] = 'Detail Invoice';
        $data['invoice'] = $this->billing_model->get_invoice_by_id($id);
        
        if (!$data['invoice']) {
            set_message('error', 'Invoice tidak ditemukan');
            redirect('billing');
        }
        
        // Get detail pengiriman
        $data['pengiriman'] = $this->billing_model->get_pengiriman_by_invoice(
            $data['invoice']['id_customer'],
            $data['invoice']['periode_bulan'],
            $data['invoice']['periode_tahun']
        );
        
        // Get payment history
        $data['payments'] = $this->billing_model->get_payment_history($id);
        
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('billing/detail', $data);
        $this->load->view('templates/footer');
    }
    
    /**
     * Form input pembayaran
     */
    public function input_payment($id_invoice) {
        header('Content-Type: application/json');
        
        $this->form_validation->set_rules('jumlah_bayar', 'Jumlah Bayar', 'required|numeric');
        $this->form_validation->set_rules('tanggal_bayar', 'Tanggal Bayar', 'required');
        $this->form_validation->set_rules('metode_bayar', 'Metode Bayar', 'required');
        
        if ($this->form_validation->run() == FALSE) {
            echo json_encode([
                'success' => false,
                'message' => strip_tags(validation_errors())
            ]);
            return;
        }
        
        try {
            $data = [
                'id_invoice' => $id_invoice,
                'jumlah_bayar' => $this->input->post('jumlah_bayar'),
                'tanggal_bayar' => $this->input->post('tanggal_bayar'),
                'metode_bayar' => $this->input->post('metode_bayar'),
                'nomor_referensi' => $this->input->post('nomor_referensi'),
                'keterangan' => $this->input->post('keterangan'),
                'created_by' => $this->session->userdata('username') ?: 'Admin'
            ];
            
            $result = $this->billing_model->input_payment($data);
            
            if ($result) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Pembayaran berhasil dicatat!'
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Gagal mencatat pembayaran'
                ]);
            }
            
        } catch (Exception $e) {
            log_message('error', 'Error input payment: ' . $e->getMessage());
            echo json_encode([
                'success' => false,
                'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()
            ]);
        }
    }
    
    /**
     * Print invoice
     */
    public function print_invoice($id) {
        $data['invoice'] = $this->billing_model->get_invoice_by_id($id);
        
        if (!$data['invoice']) {
            set_message('error', 'Invoice tidak ditemukan');
            redirect('billing');
        }
        
        // Get detail pengiriman
        $data['pengiriman'] = $this->billing_model->get_pengiriman_by_invoice(
            $data['invoice']['id_customer'],
            $data['invoice']['periode_bulan'],
            $data['invoice']['periode_tahun']
        );
        
        $this->load->view('billing/print_invoice', $data);
    }
    
    /**
     * Export invoice ke Excel
     */
    public function export_invoice($id) {
        $invoice = $this->billing_model->get_invoice_by_id($id);
        
        if (!$invoice) {
            set_message('error', 'Invoice tidak ditemukan');
            redirect('billing');
        }
        
        // Get detail pengiriman
        $pengiriman = $this->billing_model->get_pengiriman_by_invoice(
            $invoice['id_customer'],
            $invoice['periode_bulan'],
            $invoice['periode_tahun']
        );
        
        // Load Excel library
        $this->load->library('excel_generator');
        
        $this->excel_generator->export_invoice($invoice, $pengiriman);
    }
    
    /**
     * Report outstanding
     */
    public function outstanding_report() {
        $data['title'] = 'Outstanding Report';
        $data['outstanding'] = $this->billing_model->get_outstanding_report();
        
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('billing/outstanding_report', $data);
        $this->load->view('templates/footer');
    }
}
