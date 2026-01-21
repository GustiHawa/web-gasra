<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Predictive Delivery Model
 * Traffic-Aware Delivery Prediction with Google Maps API Integration
 * 
 * @property CI_DB_mssql_driver $db
 */
class Predictive_model extends CI_Model {
    
    private $google_maps_api_key;
    
    public function __construct() {
        parent::__construct();
        
        // Load Google Maps API Key dari config (atau environment variable)
        $this->google_maps_api_key = $this->config->item('google_maps_api_key') ?: 'YOUR_GOOGLE_MAPS_API_KEY_HERE';
    }
    
    /**
     * Get predictions from stored procedure
     */
    public function get_delivery_predictions($delivery_date, $zona = null, $id_customer = null, $departure_time = '08:00') {
        try {
            $sql = "EXEC sp_predict_delivery_schedule 
                    @delivery_date = ?, 
                    @zona = ?, 
                    @id_customer = ?,
                    @departure_time = ?";
            
            $query = $this->db->query($sql, [$delivery_date, $zona, $id_customer, $departure_time]);
            return $query->result_array();
        } catch (Exception $e) {
            log_message('error', 'Error get_delivery_predictions: ' . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get traffic data from Google Maps Distance Matrix API
     * 
     * @param string $origin Origin address or coordinates
     * @param string $destination Destination address or coordinates
     * @param string $departure_time Unix timestamp or "now"
     * @return array Traffic data
     */
    public function get_google_traffic_data($origin, $destination, $departure_time = 'now') {
        $url = "https://maps.googleapis.com/maps/api/distancematrix/json";
        
        $params = [
            'origins' => $origin,
            'destinations' => $destination,
            'departure_time' => $departure_time,
            'traffic_model' => 'best_guess', // or 'pessimistic', 'optimistic'
            'key' => $this->google_maps_api_key
        ];
        
        $url .= '?' . http_build_query($params);
        
        try {
            $response = file_get_contents($url);
            $data = json_decode($response, true);
            
            if ($data['status'] === 'OK') {
                $element = $data['rows'][0]['elements'][0];
                
                if ($element['status'] === 'OK') {
                    return [
                        'distance_km' => round($element['distance']['value'] / 1000, 2),
                        'distance_text' => $element['distance']['text'],
                        'duration_minutes' => round($element['duration']['value'] / 60),
                        'duration_text' => $element['duration']['text'],
                        'duration_in_traffic_minutes' => isset($element['duration_in_traffic']) 
                            ? round($element['duration_in_traffic']['value'] / 60) 
                            : round($element['duration']['value'] / 60),
                        'duration_in_traffic_text' => isset($element['duration_in_traffic']) 
                            ? $element['duration_in_traffic']['text'] 
                            : $element['duration']['text'],
                        'traffic_delay_minutes' => isset($element['duration_in_traffic']) 
                            ? round(($element['duration_in_traffic']['value'] - $element['duration']['value']) / 60)
                            : 0,
                        'status' => 'success'
                    ];
                }
            }
            
            return ['status' => 'error', 'message' => $data['status']];
            
        } catch (Exception $e) {
            log_message('error', 'Google Maps API Error: ' . $e->getMessage());
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }
    
    /**
     * Get route details from Google Maps Directions API
     * Includes traffic lights estimate
     * 
     * @param string $origin Origin address
     * @param string $destination Destination address
     * @return array Route details
     */
    public function get_route_details($origin, $destination) {
        $url = "https://maps.googleapis.com/maps/api/directions/json";
        
        $params = [
            'origin' => $origin,
            'destination' => $destination,
            'departure_time' => 'now',
            'alternatives' => 'true', // Get alternative routes
            'traffic_model' => 'best_guess',
            'key' => $this->google_maps_api_key
        ];
        
        $url .= '?' . http_build_query($params);
        
        try {
            $response = file_get_contents($url);
            $data = json_decode($response, true);
            
            if ($data['status'] === 'OK') {
                $routes = [];
                
                foreach ($data['routes'] as $index => $route) {
                    $leg = $route['legs'][0];
                    
                    // Estimate traffic lights (1 per 2km in urban areas)
                    $distance_km = $leg['distance']['value'] / 1000;
                    $traffic_light_count = round($distance_km / 2);
                    
                    // Calculate traffic condition based on duration vs duration_in_traffic
                    $duration = $leg['duration']['value'];
                    $duration_in_traffic = isset($leg['duration_in_traffic']) 
                        ? $leg['duration_in_traffic']['value'] 
                        : $duration;
                    
                    $traffic_ratio = $duration_in_traffic / $duration;
                    
                    if ($traffic_ratio >= 1.5) {
                        $traffic_condition = 'RED';
                    } elseif ($traffic_ratio >= 1.2) {
                        $traffic_condition = 'YELLOW';
                    } else {
                        $traffic_condition = 'GREEN';
                    }
                    
                    $routes[] = [
                        'route_index' => $index,
                        'is_primary' => $index === 0,
                        'summary' => $route['summary'],
                        'distance_km' => round($distance_km, 2),
                        'distance_text' => $leg['distance']['text'],
                        'duration_minutes' => round($duration / 60),
                        'duration_text' => $leg['duration']['text'],
                        'duration_in_traffic_minutes' => round($duration_in_traffic / 60),
                        'duration_in_traffic_text' => isset($leg['duration_in_traffic']) 
                            ? $leg['duration_in_traffic']['text'] 
                            : $leg['duration']['text'],
                        'traffic_delay_minutes' => round(($duration_in_traffic - $duration) / 60),
                        'traffic_condition' => $traffic_condition,
                        'traffic_light_count' => $traffic_light_count,
                        'traffic_light_delay_minutes' => $traffic_light_count * 2, // 2 min per light
                        'start_address' => $leg['start_address'],
                        'end_address' => $leg['end_address']
                    ];
                }
                
                return [
                    'status' => 'success',
                    'routes' => $routes,
                    'alternative_routes_available' => count($routes) > 1
                ];
            }
            
            return ['status' => 'error', 'message' => $data['status']];
            
        } catch (Exception $e) {
            log_message('error', 'Google Directions API Error: ' . $e->getMessage());
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }
    
    /**
     * Calculate risk score based on traffic analysis
     * 
     * @param array $traffic_data Traffic data from Google Maps
     * @param int $hour Hour of the day (0-23)
     * @return array Risk analysis
     */
    public function calculate_risk_score($traffic_data, $hour) {
        // Traffic score based on condition
        $traffic_score = 0.5;
        if ($traffic_data['traffic_condition'] === 'RED') {
            $traffic_score = 0.8;
        } elseif ($traffic_data['traffic_condition'] === 'YELLOW') {
            $traffic_score = 0.5;
        } else {
            $traffic_score = 0.2;
        }
        
        // Traffic light score
        $light_count = $traffic_data['traffic_light_count'];
        $light_score = $light_count > 10 ? 0.9 : ($light_count > 5 ? 0.6 : 0.3);
        
        // Distance score
        $distance = $traffic_data['distance_km'];
        $distance_score = $distance > 40 ? 0.8 : ($distance > 25 ? 0.5 : 0.3);
        
        // Time score (rush hour detection)
        $time_score = 0.4;
        if (($hour >= 7 && $hour <= 9) || ($hour >= 17 && $hour <= 19)) {
            $time_score = 0.9;
        }
        
        // Calculate weighted risk score
        $risk_score = ($traffic_score * 0.4) + 
                     ($light_score * 0.3) + 
                     ($distance_score * 0.2) + 
                     ($time_score * 0.1);
        
        // Determine risk level
        if ($risk_score >= 0.7) {
            $risk_level = 'HIGH';
            $delay_probability = rand(40, 70);
        } elseif ($risk_score >= 0.5) {
            $risk_level = 'MEDIUM';
            $delay_probability = rand(20, 40);
        } else {
            $risk_level = 'LOW';
            $delay_probability = rand(5, 20);
        }
        
        return [
            'risk_score' => round($risk_score, 2),
            'risk_level' => $risk_level,
            'delay_probability_percent' => $delay_probability,
            'components' => [
                'traffic_score' => round($traffic_score, 2),
                'light_score' => round($light_score, 2),
                'distance_score' => round($distance_score, 2),
                'time_score' => round($time_score, 2)
            ]
        ];
    }
    
    /**
     * Generate optimized delivery schedule with real Google Maps data
     * 
     * @param date $delivery_date Delivery date
     * @param string $zona Optional zona filter
     * @param int $id_customer Optional single customer
     * @param time $departure_time Start time
     * @return array Optimized schedule with traffic analysis
     */
    public function generate_optimized_schedule($delivery_date, $zona = null, $id_customer = null, $departure_time = '08:00') {
        // Get customer list
        $this->db->select('c.id_customer, c.nama_customer, c.alamat, c.zona, c.latitude, c.longitude');
        $this->db->from('master_customer c');
        $this->db->where('c.is_active', 1);
        $this->db->where('c.payment_terms', 'POSTPAID');
        
        if ($zona) {
            $this->db->where('c.zona', $zona);
        }
        
        if ($id_customer) {
            $this->db->where('c.id_customer', $id_customer);
        }
        
        $this->db->order_by('c.zona, c.nama_customer');
        
        $customers = $this->db->get()->result_array();
        
        $schedule = [];
        $current_time = strtotime($departure_time);
        $origin = "-6.2088,106.8456"; // Jakarta HQ (example, ganti dengan alamat plant)
        
        foreach ($customers as $index => $customer) {
            $destination = $customer['alamat'];
            
            // If coordinates available, use them
            if ($customer['latitude'] && $customer['longitude']) {
                $destination = $customer['latitude'] . ',' . $customer['longitude'];
            }
            
            // Get traffic data from Google Maps
            $traffic_data = $this->get_route_details($origin, $destination);
            
            if ($traffic_data['status'] === 'success') {
                $primary_route = $traffic_data['routes'][0];
                
                // Calculate risk
                $hour = date('G', $current_time);
                $risk = $this->calculate_risk_score($primary_route, $hour);
                
                // Predicted arrival time
                $total_duration = $primary_route['duration_in_traffic_minutes'] + 
                                $primary_route['traffic_light_delay_minutes'];
                
                $arrival_time = $current_time + ($total_duration * 60);
                
                $schedule[] = array_merge($customer, [
                    'route_sequence' => $index + 1,
                    'departure_time' => date('H:i', $current_time),
                    'arrival_time' => date('H:i', $arrival_time),
                    'route_data' => $primary_route,
                    'risk_analysis' => $risk,
                    'alternative_routes' => array_slice($traffic_data['routes'], 1) // Skip primary
                ]);
                
                // Update current time (arrival + 30 min loading/unloading)
                $current_time = $arrival_time + (30 * 60);
                
                // Update origin untuk customer berikutnya
                $origin = $destination;
            }
        }
        
        return $schedule;
    }
    
    /**
     * Get historical prediction accuracy
     */
    public function get_prediction_accuracy($days = 30) {
        $sql = "SELECT 
                    AVG(prediction_accuracy) AS avg_accuracy,
                    COUNT(*) AS total_predictions,
                    SUM(CASE WHEN prediction_accuracy >= 0.8 THEN 1 ELSE 0 END) AS accurate_predictions
                FROM predictive_analytics
                WHERE prediction_date >= DATEADD(DAY, -?, GETDATE())
                  AND actual_arrival_time IS NOT NULL";
        
        $query = $this->db->query($sql, [$days]);
        return $query->row_array();
    }
    
    /**
     * Update actual delivery time untuk learning
     */
    public function update_actual_delivery($id_prediction, $actual_arrival_time) {
        $prediction = $this->db->get_where('predictive_analytics', ['id_prediction' => $id_prediction])->row_array();
        
        if ($prediction) {
            $predicted_minutes = strtotime($prediction['predicted_arrival_time']) - strtotime('00:00:00');
            $actual_minutes = strtotime($actual_arrival_time) - strtotime('00:00:00');
            
            $accuracy = 1 - (abs($predicted_minutes - $actual_minutes) / $predicted_minutes);
            $accuracy = max(0, min(1, $accuracy)); // Clamp between 0 and 1
            
            $this->db->where('id_prediction', $id_prediction);
            $this->db->update('predictive_analytics', [
                'actual_arrival_time' => $actual_arrival_time,
                'actual_delay_minutes' => ($actual_minutes - $predicted_minutes),
                'prediction_accuracy' => round($accuracy, 2)
            ]);
            
            return true;
        }
        
        return false;
    }
}
