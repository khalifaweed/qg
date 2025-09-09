<?php

class CompanyHub_Security {
    
    private static $instance = null;
    
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        add_action('init', array($this, 'init_security'));
        add_filter('wp_headers', array($this, 'add_security_headers'));
    }
    
    public function init_security() {
        // Rate limiting for API endpoints
        add_action('rest_api_init', array($this, 'setup_rate_limiting'));
        
        // CSRF protection
        add_action('wp_ajax_company_hub_action', array($this, 'verify_nonce'));
        add_action('wp_ajax_nopriv_company_hub_action', array($this, 'verify_nonce'));
        
        // Input sanitization hooks
        add_filter('company_hub_sanitize_input', array($this, 'sanitize_input'), 10, 2);
    }
    
    public function add_security_headers($headers) {
        // Only add headers for Company Hub pages
        if (!get_query_var('company_hub_page')) {
            return $headers;
        }
        
        $headers['X-Content-Type-Options'] = 'nosniff';
        $headers['X-Frame-Options'] = 'SAMEORIGIN';
        $headers['X-XSS-Protection'] = '1; mode=block';
        $headers['Referrer-Policy'] = 'strict-origin-when-cross-origin';
        
        // CSP for Company Hub pages
        $csp = "default-src 'self'; ";
        $csp .= "script-src 'self' 'unsafe-inline' 'unsafe-eval'; ";
        $csp .= "style-src 'self' 'unsafe-inline'; ";
        $csp .= "img-src 'self' data: https:; ";
        $csp .= "font-src 'self' data:; ";
        $csp .= "connect-src 'self' " . rest_url() . "; ";
        
        $headers['Content-Security-Policy'] = $csp;
        
        return $headers;
    }
    
    public function setup_rate_limiting() {
        // Simple rate limiting for login attempts
        add_filter('rest_pre_dispatch', array($this, 'rate_limit_login'), 10, 3);
    }
    
    public function rate_limit_login($result, $server, $request) {
        $route = $request->get_route();
        
        if ($route === '/company-hub/v1/auth/login') {
            $ip = $this->get_client_ip();
            $attempts_key = 'ch_login_attempts_' . md5($ip);
            $attempts = get_transient($attempts_key);
            
            if ($attempts && $attempts >= 5) {
                return new WP_Error(
                    'too_many_attempts',
                    __('Muitas tentativas de login. Tente novamente em 15 minutos.', 'company-hub'),
                    array('status' => 429)
                );
            }
        }
        
        return $result;
    }
    
    public function verify_nonce() {
        if (!wp_verify_nonce($_POST['security'], 'company_hub_nonce')) {
            wp_die(__('Erro de segurança. Recarregue a página e tente novamente.', 'company-hub'));
        }
    }
    
    public function sanitize_input($value, $type = 'text') {
        switch ($type) {
            case 'email':
                return sanitize_email($value);
            case 'url':
                return esc_url_raw($value);
            case 'textarea':
                return sanitize_textarea_field($value);
            case 'html':
                return wp_kses_post($value);
            case 'int':
                return intval($value);
            case 'float':
                return floatval($value);
            case 'text':
            default:
                return sanitize_text_field($value);
        }
    }
    
    public function get_client_ip() {
        $ip_keys = array(
            'HTTP_CF_CONNECTING_IP',
            'HTTP_CLIENT_IP',
            'HTTP_X_FORWARDED_FOR',
            'HTTP_X_FORWARDED',
            'HTTP_X_CLUSTER_CLIENT_IP',
            'HTTP_FORWARDED_FOR',
            'HTTP_FORWARDED',
            'REMOTE_ADDR'
        );
        
        foreach ($ip_keys as $key) {
            if (array_key_exists($key, $_SERVER) === true) {
                foreach (explode(',', $_SERVER[$key]) as $ip) {
                    $ip = trim($ip);
                    if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false) {
                        return $ip;
                    }
                }
            }
        }
        
        return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    }
    
    public static function hash_password($password) {
        return password_hash($password, PASSWORD_DEFAULT);
    }
    
    public static function verify_password($password, $hash) {
        return password_verify($password, $hash);
    }
    
    public static function generate_token($length = 32) {
        return bin2hex(random_bytes($length));
    }
    
    public static function encrypt_data($data, $key = null) {
        if (!$key) {
            $key = wp_salt('auth');
        }
        
        $method = 'AES-256-CBC';
        $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length($method));
        $encrypted = openssl_encrypt($data, $method, $key, 0, $iv);
        
        return base64_encode($iv . $encrypted);
    }
    
    public static function decrypt_data($data, $key = null) {
        if (!$key) {
            $key = wp_salt('auth');
        }
        
        $data = base64_decode($data);
        $method = 'AES-256-CBC';
        $iv_length = openssl_cipher_iv_length($method);
        $iv = substr($data, 0, $iv_length);
        $encrypted = substr($data, $iv_length);
        
        return openssl_decrypt($encrypted, $method, $key, 0, $iv);
    }
}