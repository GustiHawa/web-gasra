<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property Master_model $master_model
 */
class Master extends Admin_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('master_model');
    }
    
    public function index() {
        redirect('master/customer');
    }
    
    public function customer() {
        $data['title'] = 'Master Customer';
        $data['customers'] = $this->master_model->get_customers_for_display();
        
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('master/customer', $data);
        $this->load->view('templates/footer');
    }
    
    public function rc_unit() {
        $data['title'] = 'Master RC/Unit';
        $data['rc_units'] = $this->master_model->get_rc_units_for_display();
        
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('master/rc_unit', $data);
        $this->load->view('templates/footer');
    }
    
    public function customer_store() {
        header('Content-Type: application/json');
        
        $this->form_validation->set_rules('nama_customer', 'Customer Name', 'required|trim');
        $this->form_validation->set_rules('harga_per_sm3', 'Price per SM3', 'required|numeric');
        $this->form_validation->set_rules('kota', 'City', 'required|trim');
        $this->form_validation->set_rules('jarak_km', 'Distance (KM)', 'required|numeric');
        
        if ($this->form_validation->run() == FALSE) {
            echo json_encode([
                'success' => false,
                'message' => strip_tags(validation_errors())
            ]);
            return;
        }
        
        try {
            // Generate kode_customer
            $last_customer = $this->db->query("SELECT TOP 1 id_customer FROM master_customer ORDER BY id_customer DESC")->row();
            $next_id = $last_customer ? $last_customer->id_customer + 1 : 1;
            $kode_customer = 'CUST-' . str_pad($next_id, 3, '0', STR_PAD_LEFT);
            
            $data = [
                'kode_customer' => $kode_customer,
                'nama_customer' => $this->input->post('nama_customer'),
                'alamat' => $this->input->post('alamat'),
                'kota' => $this->input->post('kota'),
                'jarak_km' => $this->input->post('jarak_km'),
                'harga_per_sm3' => $this->input->post('harga_per_sm3'),
                'biaya_kirim_per_km' => $this->input->post('biaya_kirim_per_km') ?: 6000,
                'target_kirim_bulanan' => $this->input->post('target_kirim_bulanan') ?: 0,
                'is_active' => $this->input->post('is_active') ? 1 : 0,
                'created_date' => date('Y-m-d H:i:s')
            ];
            
            if ($this->master_model->insert_customer($data)) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Customer added successfully!'
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Failed to add customer to database.'
                ]);
            }
        } catch (Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }
    
    public function rc_unit_store() {
        header('Content-Type: application/json');
        
        $this->form_validation->set_rules('no_unit', 'Unit Number', 'required|trim');
        
        if ($this->form_validation->run() == FALSE) {
            echo json_encode([
                'success' => false,
                'message' => strip_tags(validation_errors())
            ]);
            return;
        }
        
        try {
            $data = [
                'no_unit' => $this->input->post('no_unit'),
                'deskripsi' => $this->input->post('deskripsi'),
                'is_active' => $this->input->post('is_active') ? 1 : 0,
                'created_date' => date('Y-m-d H:i:s')
            ];
            
            if ($this->master_model->insert_rc_unit($data)) {
                echo json_encode([
                    'success' => true,
                    'message' => 'RC/Unit added successfully!'
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Failed to add RC/Unit to database.'
                ]);
            }
        } catch (Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }
    
    public function customer_update() {
        header('Content-Type: application/json');
        
        $this->form_validation->set_rules('id_customer', 'Customer ID', 'required');
        $this->form_validation->set_rules('nama_customer', 'Customer Name', 'required|trim');
        $this->form_validation->set_rules('harga_per_sm3', 'Price per SM3', 'required|numeric');
        $this->form_validation->set_rules('kota', 'City', 'required|trim');
        $this->form_validation->set_rules('jarak_km', 'Distance (KM)', 'required|numeric');
        
        if ($this->form_validation->run() == FALSE) {
            echo json_encode([
                'success' => false,
                'message' => strip_tags(validation_errors())
            ]);
            return;
        }
        
        try {
            $id = $this->input->post('id_customer');
            $is_active = $this->input->post('is_active');
            $data = [
                'nama_customer' => $this->input->post('nama_customer'),
                'alamat' => $this->input->post('alamat'),
                'kota' => $this->input->post('kota'),
                'jarak_km' => $this->input->post('jarak_km'),
                'harga_per_sm3' => $this->input->post('harga_per_sm3'),
                'biaya_kirim_per_km' => $this->input->post('biaya_kirim_per_km') ?: 6000,
                'target_kirim_bulanan' => $this->input->post('target_kirim_bulanan') ?: 0,
                'is_active' => ($is_active !== null && $is_active !== '') ? (int)$is_active : 1,
                'updated_date' => date('Y-m-d H:i:s')
            ];
            
            if ($this->master_model->update_customer($id, $data)) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Customer updated successfully!'
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Failed to update customer.'
                ]);
            }
        } catch (Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }
    
    public function rc_unit_update() {
        header('Content-Type: application/json');
        
        $this->form_validation->set_rules('id_rc', 'RC ID', 'required');
        $this->form_validation->set_rules('no_unit', 'Unit Number', 'required|trim');
        
        if ($this->form_validation->run() == FALSE) {
            echo json_encode([
                'success' => false,
                'message' => strip_tags(validation_errors())
            ]);
            return;
        }
        
        try {
            $id = $this->input->post('id_rc');
            $is_active = $this->input->post('is_active');
            $data = [
                'no_unit' => $this->input->post('no_unit'),
                'deskripsi' => $this->input->post('deskripsi'),
                'is_active' => ($is_active !== null && $is_active !== '') ? (int)$is_active : 1
            ];
            
            if ($this->master_model->update_rc_unit($id, $data)) {
                echo json_encode([
                    'success' => true,
                    'message' => 'RC/Unit updated successfully!'
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Failed to update RC/Unit.'
                ]);
            }
        } catch (Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }
    
    public function customer_delete() {
        // Set JSON header
        header('Content-Type: application/json');
        
        // Get ID from POST
        $id = $this->input->post('id');
        
        // Validate ID
        if (!$id || !is_numeric($id)) {
            echo json_encode([
                'success' => false,
                'message' => 'Invalid Customer ID'
            ]);
            return;
        }
        
        try {
            // Log the attempt
            log_message('info', 'Attempting to delete customer ID: ' . $id);
            
            // Call model delete function
            $result = $this->master_model->delete_customer($id);
            
            // Log result
            log_message('info', 'Delete customer result: ' . ($result ? 'SUCCESS' : 'FAILED'));
            
            if ($result) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Customer deleted successfully!'
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Failed to delete customer. Customer may not exist.'
                ]);
            }
        } catch (Exception $e) {
            log_message('error', 'Delete customer exception: ' . $e->getMessage());
            echo json_encode([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }
    
    public function rc_unit_delete() {
        // Set JSON header
        header('Content-Type: application/json');
        
        // Get ID from POST
        $id = $this->input->post('id');
        
        // Validate ID
        if (!$id || !is_numeric($id)) {
            echo json_encode([
                'success' => false,
                'message' => 'Invalid RC/Unit ID'
            ]);
            return;
        }
        
        try {
            // Log the attempt
            log_message('info', 'Attempting to delete RC/Unit ID: ' . $id);
            
            // Call model delete function
            $result = $this->master_model->delete_rc_unit($id);
            
            // Log result
            log_message('info', 'Delete RC/Unit result: ' . ($result ? 'SUCCESS' : 'FAILED'));
            
            if ($result) {
                echo json_encode([
                    'success' => true,
                    'message' => 'RC/Unit deleted successfully!'
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Failed to delete RC/Unit. Unit may not exist.'
                ]);
            }
        } catch (Exception $e) {
            log_message('error', 'Delete RC/Unit exception: ' . $e->getMessage());
            echo json_encode([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }
    
    public function stock_kereta() {
        $data['title'] = 'Stock Kereta Management';
        $data['stock_data'] = $this->master_model->get_stock_kereta();
        $data['customers'] = $this->master_model->get_all_customers();
        
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('master/stock_kereta', $data);
        $this->load->view('templates/footer');
    }
    
    public function stock_kereta_detail($id_customer) {
        $data['title'] = 'Stock Kereta Detail - Customer';
        $data['customer'] = $this->master_model->get_customer_by_id($id_customer);
        $data['stock_detail'] = $this->master_model->get_stock_kereta_by_customer($id_customer);
        
        if (!$data['customer']) {
            set_message('error', 'Customer tidak ditemukan');
            redirect('master/stock-kereta');
        }
        
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('master/stock_kereta_detail', $data);
        $this->load->view('templates/footer');
    }
    
    public function stock_kereta_update() {
        header('Content-Type: application/json');
        
        $id = $this->input->post('id_stock');
        $stock_tersedia = $this->input->post('stock_tersedia');
        $stock_terpakai = $this->input->post('stock_terpakai');
        $stock_maintenance = $this->input->post('stock_maintenance');
        
        if (empty($id)) {
            echo json_encode([
                'success' => false,
                'message' => 'Invalid Stock ID'
            ]);
            return;
        }
        
        $result = $this->master_model->update_stock_kereta($id, [
            'stock_tersedia' => $stock_tersedia,
            'stock_terpakai' => $stock_terpakai,
            'stock_maintenance' => $stock_maintenance
        ]);
        
        if ($result) {
            echo json_encode([
                'success' => true,
                'message' => 'Stock updated successfully!'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Failed to update stock'
            ]);
        }
    }
}
