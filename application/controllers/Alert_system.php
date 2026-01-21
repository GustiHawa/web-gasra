<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Alert_system extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Alert_model');
        $this->load->helper('url');
        $this->load->library('session');
        
        // Check if user is logged in
        if (!$this->session->userdata('username')) {
            redirect('auth/login');
        }
    }
    
    /**
     * Main Alert Dashboard
     */
    public function index() {
        $data['title'] = 'Alert & Notification System';
        $data['page'] = 'alert/index';
        
        // Get alert summary
        $data['summary'] = $this->Alert_model->get_alert_summary();
        $data['active_alerts'] = $this->Alert_model->get_active_alerts();
        $data['alert_history'] = $this->Alert_model->get_alert_history(7); // Last 7 days
        
        $this->load->view('templates/layout', $data);
    }
    
    /**
     * Alert List (with filters)
     */
    public function alert_list() {
        $data['title'] = 'Daftar Alert';
        $data['page'] = 'alert/alert_list';
        
        $filters = array(
            'alert_type' => $this->input->get('alert_type'),
            'alert_level' => $this->input->get('alert_level'),
            'status' => $this->input->get('status'),
            'tanggal_dari' => $this->input->get('tanggal_dari'),
            'tanggal_sampai' => $this->input->get('tanggal_sampai')
        );
        
        $data['filters'] = $filters;
        $data['alerts'] = $this->Alert_model->get_alerts_by_filter($filters);
        
        $this->load->view('templates/layout', $data);
    }
    
    /**
     * Create Manual Alert
     */
    public function create_alert() {
        $data = array(
            'alert_type' => $this->input->post('alert_type'),
            'alert_level' => $this->input->post('alert_level'),
            'id_customer' => $this->input->post('id_customer'),
            'alert_title' => $this->input->post('alert_title'),
            'alert_message' => $this->input->post('alert_message'),
            'suggested_action' => $this->input->post('suggested_action'),
            'created_by' => $this->session->userdata('username')
        );
        
        // Validation
        if (empty($data['alert_title']) || empty($data['alert_message'])) {
            echo json_encode([
                'success' => false,
                'message' => 'Alert title dan message harus diisi'
            ]);
            return;
        }
        
        $result = $this->Alert_model->create_alert($data);
        
        if ($result['success']) {
            echo json_encode([
                'success' => true,
                'message' => 'Alert berhasil dibuat',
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
     * Acknowledge Alert (Mark as resolved)
     */
    public function acknowledge_alert() {
        $id_alert = $this->input->post('id_alert');
        $resolution_notes = $this->input->post('resolution_notes');
        $resolved_by = $this->session->userdata('username');
        
        if (empty($id_alert)) {
            echo json_encode([
                'success' => false,
                'message' => 'ID Alert required'
            ]);
            return;
        }
        
        $result = $this->Alert_model->acknowledge_alert($id_alert, $resolution_notes, $resolved_by);
        
        if ($result['success']) {
            echo json_encode([
                'success' => true,
                'message' => 'Alert berhasil di-acknowledge'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => $result['message']
            ]);
        }
    }
    
    /**
     * Dismiss Alert (Mark as dismissed)
     */
    public function dismiss_alert() {
        $id_alert = $this->input->post('id_alert');
        $dismiss_reason = $this->input->post('dismiss_reason');
        $dismissed_by = $this->session->userdata('username');
        
        if (empty($id_alert)) {
            echo json_encode([
                'success' => false,
                'message' => 'ID Alert required'
            ]);
            return;
        }
        
        $result = $this->Alert_model->dismiss_alert($id_alert, $dismiss_reason, $dismissed_by);
        
        if ($result['success']) {
            echo json_encode([
                'success' => true,
                'message' => 'Alert berhasil di-dismiss'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => $result['message']
            ]);
        }
    }
    
    /**
     * Get Unread Alert Count (for notification badge)
     */
    public function get_unread_count() {
        $count = $this->Alert_model->get_unread_alert_count();
        echo json_encode([
            'success' => true,
            'count' => $count
        ]);
    }
    
    /**
     * API: Get Real-time Alerts (for AJAX refresh)
     */
    public function ajax_get_alerts() {
        $alert_level = $this->input->post('alert_level'); // Optional filter
        
        $alerts = $this->Alert_model->get_active_alerts($alert_level);
        
        echo json_encode([
            'success' => true,
            'data' => $alerts,
            'count' => count($alerts)
        ]);
    }
}
