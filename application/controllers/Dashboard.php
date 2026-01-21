<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Dashboard untuk Rack Cradle System
 * Monitoring pengiriman harian, volume Sm³, kontrak, dan status pembayaran
 * 
 * @property Dashboard_model $dashboard_model
 * @property Master_model $master_model
 */
class Dashboard extends Admin_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('dashboard_model');
        $this->load->model('master_model');
    }
    
    /**
     * Main Dashboard Page - Operational Dashboard
     */
    public function index() {
        $data['title'] = 'Dashboard Operasional - Rack Cradle System';
        
        // Get tanggal filter (default today)
        $tanggal = $this->input->get('tanggal') ?: date('Y-m-d');
        $data['tanggal'] = $tanggal;
        
        // Get dashboard statistics from stored procedure
        $data['stats'] = $this->dashboard_model->get_dashboard_stats($tanggal);
        
        // Get pengiriman hari ini
        $data['pengiriman_hari_ini'] = $this->dashboard_model->get_pengiriman_hari_ini($tanggal);
        
        // Get jadwal pengiriman hari ini
        $data['jadwal_hari_ini'] = $this->dashboard_model->get_jadwal_pengiriman_hari_ini($tanggal);
        
        // Get zona aktif dengan detail
        $data['zona_aktif'] = $this->dashboard_model->get_zona_aktif($tanggal);
        
        // Get rack status summary
        $data['rack_status'] = $this->dashboard_model->get_rack_status_summary();
        
        // Get customer dengan tunggakan
        $data['customer_tunggakan'] = $this->dashboard_model->get_customer_tunggakan();
        
        // Get top 5 customers by volume this month
        $data['top_customers'] = $this->dashboard_model->get_top_customers_by_volume(5);
        
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('dashboard/index', $data);
        $this->load->view('templates/footer');
    }
    
    /**
     * Dashboard 1: Predictive Analisa Jadwal Pengiriman
     * Focus: Scheduling, prediksi delay, volume vs kapasitas
     */
    public function predictive() {
        $data['title'] = 'Dashboard Predictive Jadwal Pengiriman';
        
        // Get jadwal pengiriman statistics
        $data['stats'] = $this->dashboard_model->get_jadwal_stats();
        
        // Get calendar/timeline jadwal per customer (7 hari ke depan)
        $data['jadwal_timeline'] = $this->dashboard_model->get_jadwal_timeline(7);
        
        // Get volume pengiriman vs kapasitas kereta (chart data)
        $data['volume_vs_capacity'] = $this->dashboard_model->get_volume_vs_capacity();
        
        // Get prediksi keterlambatan berdasarkan historical
        $data['predictive_delays'] = $this->dashboard_model->get_predictive_delays();
        
        // Get zona dengan risiko delay tertinggi
        $data['high_risk_zones'] = $this->dashboard_model->get_high_risk_zones();
        
        // Get customer dengan target kirim hari ini
        $data['todays_targets'] = $this->dashboard_model->get_todays_delivery_targets();
        
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('dashboard/predictive', $data);
        $this->load->view('templates/footer');
    }
    
    /**
     * Dashboard 2: Early Warning Predictive Gabungan
     * Focus: Transaksi real-time + Revenue + Biaya Pengiriman
     */
    public function early_warning() {
        $data['title'] = 'Dashboard Early Warning System';
        
        // A. Status Real-time Transaksi Pengiriman
        $data['transaksi_realtime'] = $this->dashboard_model->get_realtime_transactions();
        $data['transaksi_stats'] = array(
            'today' => $this->dashboard_model->get_transaction_count_today(),
            'this_week' => $this->dashboard_model->get_transaction_count_week(),
            'this_month' => $this->dashboard_model->get_transaction_count_month()
        );
        
        // B. Total Revenue per Customer (Top 10)
        $data['revenue_per_customer'] = $this->dashboard_model->get_revenue_per_customer(10);
        $data['total_revenue'] = $this->dashboard_model->get_total_revenue();
        
        // C. Predictive Biaya Pengiriman (Jarak x Rp 6.000/km)
        $data['biaya_pengiriman'] = $this->dashboard_model->get_biaya_pengiriman_analysis();
        $data['total_biaya_estimated'] = $this->dashboard_model->get_total_biaya_estimated();
        
        // Early Warning Alerts
        $data['alerts'] = array(
            'late_deliveries' => $this->dashboard_model->get_late_deliveries(),
            'low_revenue_customers' => $this->dashboard_model->get_low_revenue_customers(),
            'high_cost_routes' => $this->dashboard_model->get_high_cost_routes()
        );
        
        // Charts data
        $data['revenue_trend'] = $this->dashboard_model->get_revenue_trend_weekly();
        $data['biaya_trend'] = $this->dashboard_model->get_biaya_trend_weekly();
        
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('dashboard/early_warning', $data);
        $this->load->view('templates/footer');
    }
    
    /**
     * Dashboard 3: Monitoring Stock Kereta
     * Focus: Ketersediaan vs kebutuhan, alokasi per customer
     */
    public function stock_kereta() {
        $data['title'] = 'Dashboard Monitoring Stock Kereta';
        
        // Get stock statistics
        $data['stock_stats'] = array(
            'total_kereta' => $this->dashboard_model->get_total_kereta(),
            'kereta_available' => $this->dashboard_model->get_available_kereta(),
            'kereta_in_use' => $this->dashboard_model->get_in_use_kereta(),
            'kereta_maintenance' => $this->dashboard_model->get_maintenance_kereta()
        );
        
        // Get ketersediaan vs kebutuhan per customer
        $data['stock_vs_need'] = $this->dashboard_model->get_stock_vs_need_per_customer();
        
        // Get alokasi kereta per customer
        $data['alokasi_kereta'] = $this->dashboard_model->get_alokasi_kereta_per_customer();
        
        // Warning: Customer dengan stock tidak mencukupi
        $data['insufficient_stock'] = $this->dashboard_model->get_insufficient_stock_customers();
        
        // Chart: Stock movement (7 hari terakhir)
        $data['stock_movement'] = $this->dashboard_model->get_stock_movement_chart(7);
        
        // Chart: Stock by customer (bar chart)
        $data['stock_by_customer'] = $this->dashboard_model->get_stock_by_customer_chart();
        
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('dashboard/stock_kereta', $data);
        $this->load->view('templates/footer');
    }
    
    /**
     * AJAX: Get Chart Data
     */
    public function get_chart_data() {
        $type = $this->input->get('type');
        
        $result = array();
        
        switch($type) {
            case 'revenue':
                $result = $this->dashboard_model->get_monthly_revenue_chart();
                break;
            case 'trend':
                $result = $this->dashboard_model->get_delivery_trend();
                break;
            case 'zone':
                $result = $this->dashboard_model->get_zone_performance();
                break;
            default:
                $result = array('error' => 'Invalid type');
        }
        
        header('Content-Type: application/json');
        echo json_encode($result);
    }
    
    /**
     * Helper: Get unique zones
     */
    private function get_unique_zones() {
        $sql = "SELECT DISTINCT kota FROM master_customer WHERE is_active = 1 ORDER BY kota";
        $query = $this->db->query($sql);
        
        $zones = array();
        foreach($query->result_array() as $row) {
            $zones[] = $row['kota'];
        }
        
        return $zones;
    }
}
