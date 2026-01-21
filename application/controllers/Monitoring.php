<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Monitoring extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Monitoring_model');
        $this->load->model('Dashboard_model');
        $this->load->helper('url');
        $this->load->library('session');
        
        // Check if user is logged in
        if (!$this->session->userdata('username')) {
            redirect('auth/login');
        }
    }
    
    /**
     * Main Monitoring Dashboard
     */
    public function index() {
        $data['title'] = 'Monitoring Rack & Delivery';
        $data['page'] = 'monitoring/index';
        
        // Get summary data
        $data['summary'] = $this->Monitoring_model->get_monitoring_summary();
        $data['active_deliveries'] = $this->Monitoring_model->get_active_deliveries_with_risk();
        $data['tabung_siluman'] = $this->Dashboard_model->get_tabung_siluman(30);
        $data['early_warning'] = $this->Dashboard_model->get_early_warning_contract(5);
        
        $this->load->view('templates/layout', $data);
    }
    
    /**
     * Tabung Siluman Report (Missing Racks > 30 days)
     */
    public function tabung_siluman() {
        $data['title'] = 'Laporan Tabung Siluman';
        $data['page'] = 'monitoring/tabung_siluman';
        
        $threshold = $this->input->get('threshold') ? intval($this->input->get('threshold')) : 30;
        $data['threshold'] = $threshold;
        $data['tabung_siluman'] = $this->Dashboard_model->get_tabung_siluman($threshold);
        
        // Group by alert level
        $data['critical'] = array_filter($data['tabung_siluman'], function($item) {
            return $item['alert_level'] == 'CRITICAL';
        });
        
        $data['high'] = array_filter($data['tabung_siluman'], function($item) {
            return $item['alert_level'] == 'HIGH';
        });
        
        $data['medium'] = array_filter($data['tabung_siluman'], function($item) {
            return $item['alert_level'] == 'MEDIUM';
        });
        
        $this->load->view('templates/layout', $data);
    }
    
    /**
     * Predictive Delivery Analytics
     */
    public function predictive() {
        $data['title'] = 'Analitik Prediktif Pengiriman';
        $data['page'] = 'monitoring/predictive';
        
        // Get predictive data
        $data['predictions'] = $this->Monitoring_model->get_delivery_predictions();
        $data['risk_analysis'] = $this->Monitoring_model->get_risk_analysis();
        $data['early_warning'] = $this->Dashboard_model->get_early_warning_contract(5);
        
        $this->load->view('templates/layout', $data);
    }
    
    /**
     * Rack Tracking Real-time
     */
    public function rack_tracking() {
        $data['title'] = 'Tracking Rack Real-time';
        $data['page'] = 'monitoring/rack_tracking';
        
        $data['rack_summary'] = $this->Monitoring_model->get_rack_summary();
        $data['rack_details'] = $this->Monitoring_model->get_all_racks_with_status();
        
        $this->load->view('templates/layout', $data);
    }
    
    /**
     * Contract Fulfillment Monitoring
     */
    public function contract_fulfillment() {
        $data['title'] = 'Monitoring Pemenuhan Kontrak';
        $data['page'] = 'monitoring/contract_fulfillment';
        
        $bulan = $this->input->get('bulan') ? $this->input->get('bulan') : date('Y-m-01');
        $data['bulan'] = $bulan;
        
        $data['contract_status'] = $this->Monitoring_model->get_contract_fulfillment_status($bulan);
        $data['early_warning'] = $this->Dashboard_model->get_early_warning_contract(5);
        
        // Calculate summary
        $data['summary'] = array(
            'total_customers' => count($data['contract_status']),
            'fulfilled' => count(array_filter($data['contract_status'], function($item) {
                return $item['status_contract'] == 'FULFILLED';
            })),
            'at_risk' => count(array_filter($data['contract_status'], function($item) {
                return $item['status_contract'] == 'AT_RISK';
            })),
            'below_min' => count(array_filter($data['contract_status'], function($item) {
                return $item['status_contract'] == 'BELOW_MIN';
            }))
        );
        
        $this->load->view('templates/layout', $data);
    }
    
    /**
     * Performance Analytics
     */
    public function performance() {
        $data['title'] = 'Analisis Performa Pengiriman';
        $data['page'] = 'monitoring/performance';
        
        $filters = array(
            'bulan' => $this->input->get('bulan') ? $this->input->get('bulan') : date('Y-m-01'),
            'zona' => $this->input->get('zona')
        );
        
        $data['filters'] = $filters;
        $data['performance_data'] = $this->Monitoring_model->get_delivery_performance($filters);
        $data['zona_performance'] = $this->Monitoring_model->get_zona_performance($filters['bulan']);
        $data['driver_performance'] = $this->Monitoring_model->get_driver_performance($filters['bulan']);
        
        $this->load->view('templates/layout', $data);
    }
    
    /**
     * API: Get Real-time Rack Status
     */
    public function ajax_rack_status() {
        $rack_status = $this->Monitoring_model->get_rack_summary();
        echo json_encode(['success' => true, 'data' => $rack_status]);
    }
    
    /**
     * API: Get Active Alerts
     */
    public function ajax_active_alerts() {
        $alerts = $this->Monitoring_model->get_active_alerts();
        echo json_encode(['success' => true, 'data' => $alerts]);
    }
    
    /**
     * API: Get Delivery Risk Score
     */
    public function ajax_delivery_risk() {
        $id_customer = $this->input->post('id_customer');
        $risk_score = $this->Monitoring_model->calculate_delivery_risk($id_customer);
        echo json_encode(['success' => true, 'data' => $risk_score]);
    }
}
