<?php

class CompanyHub_Utils {
    
    public static function check_sites_uptime() {
        global $wpdb;
        
        $sites = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}ch_sites WHERE status = 'active'");
        
        foreach ($sites as $site) {
            $status = self::check_url_status($site->url);
            
            $wpdb->update(
                $wpdb->prefix . 'ch_sites',
                array(
                    'uptime_status' => $status ? 'up' : 'down',
                    'last_check' => current_time('mysql')
                ),
                array('id' => $site->id),
                array('%s', '%s'),
                array('%d')
            );
        }
    }
    
    public static function check_url_status($url) {
        $response = wp_remote_get($url, array(
            'timeout' => 10,
            'sslverify' => false,
            'user-agent' => 'Company Hub Uptime Monitor'
        ));
        
        if (is_wp_error($response)) {
            return false;
        }
        
        $status_code = wp_remote_retrieve_response_code($response);
        return $status_code >= 200 && $status_code < 400;
    }
    
    public static function cleanup_old_data() {
        global $wpdb;
        
        // Clean up old metrics (keep last 90 days)
        $wpdb->query($wpdb->prepare("
            DELETE FROM {$wpdb->prefix}ch_metrics 
            WHERE date < %s
        ", date('Y-m-d', strtotime('-90 days'))));
        
        // Clean up old login attempts
        $wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_ch_login_attempts_%'");
        
        // Clean up expired sessions
        $wpdb->query($wpdb->prepare("
            DELETE FROM {$wpdb->prefix}ch_sessions 
            WHERE expires_at < %s
        ", current_time('mysql')));
    }
    
    public static function format_currency($amount, $currency = 'BRL') {
        switch ($currency) {
            case 'BRL':
                return 'R$ ' . number_format($amount, 2, ',', '.');
            case 'USD':
                return '$' . number_format($amount, 2, '.', ',');
            case 'EUR':
                return '€' . number_format($amount, 2, ',', '.');
            default:
                return number_format($amount, 2);
        }
    }
    
    public static function log_activity($user_id, $action, $details = '') {
        global $wpdb;
        
        $wpdb->insert(
            $wpdb->prefix . 'ch_activity_log',
            array(
                'user_id' => $user_id,
                'action' => $action,
                'details' => $details,
                'ip_address' => CompanyHub_Security::get_instance()->get_client_ip(),
                'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? '',
                'created_at' => current_time('mysql')
            ),
            array('%d', '%s', '%s', '%s', '%s', '%s')
        );
    }
    
    public static function send_notification($user_id, $title, $message, $type = 'info') {
        global $wpdb;
        
        $wpdb->insert(
            $wpdb->prefix . 'ch_notifications',
            array(
                'user_id' => $user_id,
                'title' => $title,
                'message' => $message,
                'type' => $type,
                'is_read' => 0,
                'created_at' => current_time('mysql')
            ),
            array('%d', '%s', '%s', '%s', '%d', '%s')
        );
    }
    
    public static function export_data($table, $format = 'csv') {
        global $wpdb;
        
        $data = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}ch_{$table}", ARRAY_A);
        
        if (empty($data)) {
            return false;
        }
        
        switch ($format) {
            case 'json':
                return wp_json_encode($data);
            case 'csv':
            default:
                return self::array_to_csv($data);
        }
    }
    
    private static function array_to_csv($data) {
        if (empty($data)) {
            return '';
        }
        
        $output = fopen('php://temp', 'r+');
        
        // Add headers
        fputcsv($output, array_keys($data[0]));
        
        // Add data
        foreach ($data as $row) {
            fputcsv($output, $row);
        }
        
        rewind($output);
        $csv = stream_get_contents($output);
        fclose($output);
        
        return $csv;
    }
    
    public static function validate_email($email) {
        return is_email($email);
    }
    
    public static function validate_url($url) {
        return filter_var($url, FILTER_VALIDATE_URL) !== false;
    }
    
    public static function validate_phone($phone) {
        // Simple phone validation - adjust as needed
        return preg_match('/^[\+]?[0-9\s\-\(\)]{10,}$/', $phone);
    }
    
    public static function get_user_role_capabilities($role) {
        $capabilities = array();
        
        switch ($role) {
            case 'admin':
                $capabilities = array(
                    'view_dashboard',
                    'manage_sites',
                    'manage_leads',
                    'manage_tasks',
                    'manage_financial',
                    'manage_users',
                    'manage_settings',
                    'view_analytics',
                    'manage_backlinks'
                );
                break;
            case 'collaborator':
                $capabilities = array(
                    'view_dashboard',
                    'view_sites',
                    'manage_leads',
                    'manage_tasks',
                    'view_analytics'
                );
                break;
        }
        
        return $capabilities;
    }
    
    public static function backup_database() {
        global $wpdb;
        
        $tables = array(
            'ch_users',
            'ch_sites',
            'ch_leads',
            'ch_tasks',
            'ch_financial',
            'ch_metrics',
            'ch_accounts',
            'ch_backlinks'
        );
        
        $backup_data = array();
        
        foreach ($tables as $table) {
            $backup_data[$table] = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}{$table}", ARRAY_A);
        }
        
        return wp_json_encode($backup_data);
    }
}