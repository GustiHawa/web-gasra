 <?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Predictive Delivery Controller
 * Traffic-Aware Delivery Prediction Dashboard
 * 
 * @property Predictive_model $predictive_model
 * @property Master_model $master_model
 */
class Predictive extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Predictive_model');
        $this->load->model('Master_model');
        $this->load->helper('url');
        $this->load->library('session');
        
        // Check if user is logged in
        if (!$this->session->userdata('username')) {
            redirect('auth/login');
        }
    }
    
    /**
     * Predictive Delivery Dashboard
     */
    public function index() {
        $data['title'] = 'Predictive Delivery - Traffic Analysis';
        $data['page'] = 'predictive/index';
        
        // Get filter parameters
        $delivery_date = $this->input->get('delivery_date') ?: date('Y-m-d', strtotime('+1 day'));
        $zona = $this->input->get('zona');
        $departure_time = $this->input->get('departure_time') ?: '08:00';
        
        $data['delivery_date'] = $delivery_date;
        $data['zona'] = $zona;
        $data['departure_time'] = $departure_time;
        
        // Get predictions from stored procedure (uses dummy data)
        $data['predictions'] = $this->Predictive_model->get_delivery_predictions(
            $delivery_date, 
            $zona, 
            null, 
            $departure_time
        );
        
        // Get zona list untuk filter
        $data['zona_list'] = $this->Master_model->get_zona_list();
        
        // Summary statistics
        $data['summary'] = $this->calculate_summary($data['predictions']);
        
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('predictive/index', $data);
        $this->load->view('templates/footer');
    }
    
    /**
     * Generate schedule with real Google Maps API
     */
    public function generate_with_maps() {
        $delivery_date = $this->input->post('delivery_date');
        $zona = $this->input->post('zona');
        $id_customer = $this->input->post('id_customer');
        $departure_time = $this->input->post('departure_time') ?: '08:00';
        
        // Generate schedule dengan Google Maps API
        $schedule = $this->Predictive_model->generate_optimized_schedule(
            $delivery_date,
            $zona,
            $id_customer,
            $departure_time
        );
        
        echo json_encode([
            'status' => 'success',
            'schedule' => $schedule,
            'summary' => $this->calculate_summary($schedule)
        ]);
    }
    
    /**
     * Get route details untuk specific customer
     */
    public function get_route_details() {
        $origin = $this->input->post('origin') ?: "-6.2088,106.8456"; // Jakarta HQ
        $destination = $this->input->post('destination');
        
        if (!$destination) {
            echo json_encode(['status' => 'error', 'message' => 'Destination required']);
            return;
        }
        
        $route_data = $this->Predictive_model->get_route_details($origin, $destination);
        echo json_encode($route_data);
    }
    
    /**
     * Update actual delivery time (untuk learning)
     */
    public function update_actual() {
        $id_prediction = $this->input->post('id_prediction');
        $actual_arrival_time = $this->input->post('actual_arrival_time');
        
        $result = $this->Predictive_model->update_actual_delivery($id_prediction, $actual_arrival_time);
        
        echo json_encode([
            'status' => $result ? 'success' : 'error',
            'message' => $result ? 'Actual delivery time updated' : 'Failed to update'
        ]);
    }
    
    /**
     * Prediction accuracy report
     */
    public function accuracy_report() {
        $data['title'] = 'Prediction Accuracy Report';
        $data['page'] = 'predictive/accuracy_report';
        
        $days = $this->input->get('days') ?: 30;
        $data['days'] = $days;
        
        $data['accuracy'] = $this->Predictive_model->get_prediction_accuracy($days);
        
        // Get detailed predictions with actual data
        $sql = "SELECT 
                    p.id_prediction,
                    p.delivery_date,
                    p.nama_customer,
                    p.zona,
                    p.traffic_condition,
                    p.risk_level,
                    p.predicted_arrival_time,
                    p.actual_arrival_time,
                    p.actual_delay_minutes,
                    p.prediction_accuracy
                FROM predictive_analytics p
                WHERE p.prediction_date >= DATEADD(DAY, -?, GETDATE())
                  AND p.actual_arrival_time IS NOT NULL
                ORDER BY p.delivery_date DESC";
        
        $query = $this->db->query($sql, [$days]);
        $data['predictions'] = $query->result_array();
        
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('predictive/accuracy_report', $data);
        $this->load->view('templates/footer');
    }
    
    /**
     * Route comparison (compare alternative routes)
     */
    public function compare_routes() {
        $origin = $this->input->post('origin');
        $destination = $this->input->post('destination');
        
        $route_data = $this->Predictive_model->get_route_details($origin, $destination);
        
        if ($route_data['status'] === 'success') {
            // Compare all available routes
            $comparison = [];
            
            foreach ($route_data['routes'] as $route) {
                $comparison[] = [
                    'route_name' => $route['summary'],
                    'is_primary' => $route['is_primary'],
                    'distance_km' => $route['distance_km'],
                    'duration_minutes' => $route['duration_in_traffic_minutes'],
                    'traffic_delay' => $route['traffic_delay_minutes'],
                    'traffic_condition' => $route['traffic_condition'],
                    'traffic_lights' => $route['traffic_light_count'],
                    'total_time' => $route['duration_in_traffic_minutes'] + $route['traffic_light_delay_minutes']
                ];
            }
            
            // Sort by total time
            usort($comparison, function($a, $b) {
                return $a['total_time'] - $b['total_time'];
            });
            
            echo json_encode([
                'status' => 'success',
                'routes' => $comparison,
                'fastest_route' => $comparison[0],
                'time_saved' => count($comparison) > 1 ? ($comparison[1]['total_time'] - $comparison[0]['total_time']) : 0
            ]);
        } else {
            echo json_encode($route_data);
        }
    }
    
    /**
     * Calculate summary statistics
     */
    private function calculate_summary($predictions) {
        if (empty($predictions)) {
            return [
                'total_customers' => 0,
                'high_risk_count' => 0,
                'medium_risk_count' => 0,
                'low_risk_count' => 0,
                'avg_delay_minutes' => 0,
                'total_distance_km' => 0,
                'total_traffic_lights' => 0,
                'estimated_total_time' => 0
            ];
        }
        
        $high_risk = 0;
        $medium_risk = 0;
        $low_risk = 0;
        $total_delay = 0;
        $total_distance = 0;
        $total_lights = 0;
        $total_time = 0;
        
        foreach ($predictions as $pred) {
            // Risk counting
            if (isset($pred['risk_level'])) {
                if ($pred['risk_level'] === 'HIGH') $high_risk++;
                elseif ($pred['risk_level'] === 'MEDIUM') $medium_risk++;
                else $low_risk++;
            }
            
            // Accumulate totals
            $total_delay += isset($pred['traffic_delay_minutes']) ? $pred['traffic_delay_minutes'] : 0;
            $total_distance += isset($pred['route_distance_km']) ? $pred['route_distance_km'] : 0;
            $total_lights += isset($pred['traffic_light_count']) ? $pred['traffic_light_count'] : 0;
            $total_time += isset($pred['estimated_duration_minutes']) ? $pred['estimated_duration_minutes'] : 0;
        }
        
        $count = count($predictions);
        
        return [
            'total_customers' => $count,
            'high_risk_count' => $high_risk,
            'medium_risk_count' => $medium_risk,
            'low_risk_count' => $low_risk,
            'high_risk_percent' => $count > 0 ? round(($high_risk / $count) * 100) : 0,
            'avg_delay_minutes' => $count > 0 ? round($total_delay / $count) : 0,
            'total_distance_km' => round($total_distance, 2),
            'total_traffic_lights' => $total_lights,
            'estimated_total_time' => $total_time,
            'estimated_completion_time' => $this->calculate_completion_time($predictions)
        ];
    }
    
    /**
     * Calculate estimated completion time
     */
    private function calculate_completion_time($predictions) {
        if (empty($predictions)) {
            return '-';
        }
        
        $last_prediction = end($predictions);
        return isset($last_prediction['predicted_arrival_time']) 
            ? $last_prediction['predicted_arrival_time'] 
            : '-';
    }
}
