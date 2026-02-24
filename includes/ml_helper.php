<?php
/**
 * ML Model Integration Helper
 * Provides functions to interact with the Python ML API server
 */

class MLPredictor {
    private $api_url = 'http://127.0.0.1:5000';
    private $timeout = 5;
    
    /**
     * Predict expense category based on description
     * 
     * @param string $description The expense description
     * @return array Array with 'category', 'confidence', 'success' keys
     */
    public function predict($description) {
        if (empty(trim($description))) {
            return [
                'success' => false,
                'error' => 'Description cannot be empty',
                'category' => null,
                'confidence' => 0
            ];
        }
        
        $payload = json_encode(['description' => $description]);
        
        $response = $this->make_request('POST', '/api/predict', $payload);
        
        if (!$response['success']) {
            error_log('ML Prediction error: ' . ($response['error'] ?? 'Unknown error'));
            return [
                'success' => false,
                'error' => $response['error'] ?? 'Prediction failed',
                'category' => null,
                'confidence' => 0
            ];
        }
        
        return $response;
    }
    
    /**
     * Get all available expense categories from the model
     * 
     * @return array List of categories
     */
    public function get_categories() {
        $response = $this->make_request('GET', '/api/categories', null);
        
        if ($response['success'] ?? false) {
            return $response['categories'] ?? [];
        }
        
        // Fallback categories
        return [
            'Food', 'Transport', 'Bills', 'Entertainment',
            'Shopping', 'Health', 'Education', 'Other'
        ];
    }
    
    /**
     * Check if ML server is available
     * 
     * @return bool True if server is online
     */
    public function is_available() {
        $response = $this->make_request('GET', '/api/health', null);
        return $response['status'] ?? false === 'online';
    }
    
    /**
     * Make HTTP request to ML API
     * 
     * @param string $method HTTP method (GET, POST)
     * @param string $endpoint API endpoint
     * @param string|null $data JSON payload
     * @return array Response data
     */
    private function make_request($method, $endpoint, $data = null) {
        $url = $this->api_url . $endpoint;
        
        $options = [
            'http' => [
                'method' => $method,
                'timeout' => $this->timeout,
                'header' => [
                    'Content-Type: application/json',
                    'Accept: application/json'
                ]
            ]
        ];
        
        if ($data) {
            $options['http']['content'] = $data;
        }
        
        try {
            $context = stream_context_create($options);
            $response = @file_get_contents($url, false, $context);
            
            if ($response === false) {
                // Server might not be running
                error_log("ML API Server not responding: $url");
                return ['success' => false, 'error' => 'ML API server not available'];
            }
            
            return json_decode($response, true) ?? ['success' => false, 'error' => 'Invalid response'];
        } catch (Exception $e) {
            error_log("ML API request failed: " . $e->getMessage());
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
}

// Global instance
$ml_predictor = new MLPredictor();

/**
 * Get predicted category for a description
 * 
 * @param string $description
 * @return string|null Predicted category or null
 */
function get_predicted_category($description) {
    global $ml_predictor;
    $result = $ml_predictor->predict($description);
    return $result['category'] ?? null;
}

/**
 * Get prediction with confidence
 * 
 * @param string $description
 * @return array ['category' => 'Food', 'confidence' => 0.95]
 */
function get_category_prediction($description) {
    global $ml_predictor;
    return $ml_predictor->predict($description);
}

?>
