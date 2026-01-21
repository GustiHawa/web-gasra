<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaction extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Transaction_model');
        $this->load->model('Dashboard_model');
        $this->load->helper('url');
        $this->load->library('session');
        
        // Check if user is logged in
        if (!$this->session->userdata('username')) {
            redirect('auth/login');
        }
    }
    
    /**
     * Main Transaction Page - Tampilan untuk input pengiriman
     */
    public function index() {
        $data['title'] = 'Transaksi Pengiriman';
        $data['page'] = 'transaction/index';
        
        // Get master data for dropdowns
        $data['customers'] = $this->Transaction_model->get_active_customers();
        $data['racks'] = $this->Transaction_model->get_available_racks();
        $data['drivers'] = $this->Transaction_model->get_active_drivers();
        
        $this->load->view('templates/layout', $data);
    }
    
    /**
     * API: Get customer detail by ID (untuk validasi token_aging & contract)
     */
    public function get_customer_detail() {
        $id_customer = $this->input->post('id_customer');
        
        if (!$id_customer) {
            echo json_encode(['success' => false, 'message' => 'ID Customer required']);
            return;
        }
        
        $customer = $this->Transaction_model->get_customer_detail($id_customer);
        
        if ($customer) {
            // Check if delivery allowed based on token_aging
            $delivery_allowed = in_array($customer['token_aging'], ['LUNAS', 'TUNGGAK1']);
            $warning_message = '';
            
            if ($customer['token_aging'] == 'TUNGGAK1') {
                $warning_message = 'PERINGATAN: Customer memiliki tunggakan 1 periode. Harap koordinasi dengan bagian keuangan.';
            } elseif ($customer['token_aging'] == 'TUNGGAK2') {
                $warning_message = 'PENGIRIMAN DITOLAK: Customer memiliki tunggakan >= 2 periode. Harap lunasi tunggakan terlebih dahulu.';
            }
            
            echo json_encode([
                'success' => true,
                'data' => $customer,
                'delivery_allowed' => $delivery_allowed,
                'warning_message' => $warning_message
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Customer not found']);
        }
    }
    
    /**
     * API: Get rack detail by ID
     */
    public function get_rack_detail() {
        $id_rack = $this->input->post('id_rack');
        
        if (!$id_rack) {
            echo json_encode(['success' => false, 'message' => 'ID Rack required']);
            return;
        }
        
        $rack = $this->Transaction_model->get_rack_detail($id_rack);
        
        if ($rack) {
            echo json_encode(['success' => true, 'data' => $rack]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Rack not found']);
        }
    }
    
    /**
     * Process: Save Pengiriman (Kirim Rack ke Customer)
     */
    public function save_pengiriman() {
        // Get POST data
        $data = array(
            'tanggal' => $this->input->post('tanggal'),
            'id_customer' => $this->input->post('id_customer'),
            'id_rack' => $this->input->post('id_rack'),
            'id_kendaraan' => $this->input->post('id_kendaraan'),
            'id_driver' => $this->input->post('id_driver'),
            'jam_kirim' => $this->input->post('jam_kirim'),
            'tekanan_kirim' => $this->input->post('tekanan_kirim'),
            'suhu_kirim' => $this->input->post('suhu_kirim'),
            'volume_sm3_flowmeter' => $this->input->post('volume_sm3_flowmeter'),
            'keterangan' => $this->input->post('keterangan'),
            'created_by' => $this->session->userdata('username')
        );
        
        // Validation
        if (empty($data['tanggal']) || empty($data['id_customer']) || empty($data['id_rack'])) {
            echo json_encode(['success' => false, 'message' => 'Data tidak lengkap']);
            return;
        }
        
        // Check token_aging customer
        $customer = $this->Transaction_model->get_customer_detail($data['id_customer']);
        if ($customer && $customer['token_aging'] == 'TUNGGAK2') {
            echo json_encode([
                'success' => false, 
                'message' => 'Pengiriman DITOLAK: Customer memiliki tunggakan >= 2 periode. Harap lunasi terlebih dahulu.'
            ]);
            return;
        }
        
        // Save transaction
        $result = $this->Transaction_model->save_pengiriman($data);
        
        if ($result['success']) {
            echo json_encode([
                'success' => true,
                'message' => 'Pengiriman berhasil disimpan',
                'no_transaksi' => $result['no_transaksi'],
                'data' => $result['data']
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => $result['message']
            ]);
        }
    }
    
    /**
     * Process: Save Pengambilan (Ambil Rack dari Customer)
     */
    public function save_pengambilan() {
        // Get POST data
        $data = array(
            'id_transaksi' => $this->input->post('id_transaksi'),
            'tanggal_ambil' => $this->input->post('tanggal_ambil'),
            'jam_ambil' => $this->input->post('jam_ambil'),
            'tekanan_ambil' => $this->input->post('tekanan_ambil'),
            'suhu_ambil' => $this->input->post('suhu_ambil'),
            'keterangan_ambil' => $this->input->post('keterangan_ambil'),
            'updated_by' => $this->session->userdata('username')
        );
        
        // Validation
        if (empty($data['id_transaksi'])) {
            echo json_encode(['success' => false, 'message' => 'ID Transaksi required']);
            return;
        }
        
        // Save pengambilan
        $result = $this->Transaction_model->save_pengambilan($data);
        
        if ($result['success']) {
            echo json_encode([
                'success' => true,
                'message' => 'Pengambilan berhasil disimpan',
                'data' => $result['data']
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => $result['message']
            ]);
        }
    }
    
    /**
     * List Pengiriman Aktif (Rack di Customer)
     */
    public function pengiriman_aktif() {
        $data['title'] = 'Pengiriman Aktif';
        $data['page'] = 'transaction/pengiriman_aktif';
        
        // Get active deliveries
        $data['pengiriman_aktif'] = $this->Transaction_model->get_active_deliveries();
        
        $this->load->view('templates/layout', $data);
    }
    
    /**
     * Riwayat Pengiriman
     */
    public function riwayat() {
        $data['title'] = 'Riwayat Pengiriman';
        $data['page'] = 'transaction/riwayat';
        
        // Get filters from GET params
        $filters = array(
            'tanggal_dari' => $this->input->get('tanggal_dari'),
            'tanggal_sampai' => $this->input->get('tanggal_sampai'),
            'id_customer' => $this->input->get('id_customer'),
            'status' => $this->input->get('status')
        );
        
        $data['filters'] = $filters;
        $data['riwayat'] = $this->Transaction_model->get_transaction_history($filters);
        $data['customers'] = $this->Transaction_model->get_active_customers();
        
        $this->load->view('templates/layout', $data);
    }
    
    /**
     * Detail Transaksi
     */
    public function detail($id_transaksi) {
        $data['title'] = 'Detail Transaksi';
        $data['page'] = 'transaction/detail';
        
        $data['transaksi'] = $this->Transaction_model->get_transaction_detail($id_transaksi);
        
        if (!$data['transaksi']) {
            $this->session->set_flashdata('error', 'Transaksi tidak ditemukan');
            redirect('transaction/riwayat');
            return;
        }
        
        $this->load->view('templates/layout', $data);
    }
}
