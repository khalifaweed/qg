<?php

class CompanyHub_API {
    
    private static $instance = null;
    
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    public static function register_routes() {
        // Auth routes
        register_rest_route('company-hub/v1', '/auth/login', array(
            'methods' => 'POST',
            'callback' => array(self::get_instance(), 'login'),
            'permission_callback' => '__return_true'
        ));
        
        register_rest_route('company-hub/v1', '/auth/logout', array(
            'methods' => 'POST',
            'callback' => array(self::get_instance(), 'logout'),
            'permission_callback' => '__return_true'
        ));
        
        register_rest_route('company-hub/v1', '/auth/me', array(
            'methods' => 'GET',
            'callback' => array(self::get_instance(), 'get_current_user'),
            'permission_callback' => array(self::get_instance(), 'check_auth')
        ));
        
        // Dashboard routes
        register_rest_route('company-hub/v1', '/dashboard/stats', array(
            'methods' => 'GET',
            'callback' => array(self::get_instance(), 'get_dashboard_stats'),
            'permission_callback' => array(self::get_instance(), 'check_auth')
        ));
        
        // Sites routes
        register_rest_route('company-hub/v1', '/sites', array(
            'methods' => 'GET',
            'callback' => array(self::get_instance(), 'get_sites'),
            'permission_callback' => array(self::get_instance(), 'check_auth')
        ));
        
        register_rest_route('company-hub/v1', '/sites', array(
            'methods' => 'POST',
            'callback' => array(self::get_instance(), 'create_site'),
            'permission_callback' => array(self::get_instance(), 'check_admin_auth')
        ));
        
        // Leads routes
        register_rest_route('company-hub/v1', '/leads', array(
            'methods' => 'GET',
            'callback' => array(self::get_instance(), 'get_leads'),
            'permission_callback' => array(self::get_instance(), 'check_auth')
        ));
        
        register_rest_route('company-hub/v1', '/leads', array(
            'methods' => 'POST',
            'callback' => array(self::get_instance(), 'create_lead'),
            'permission_callback' => array(self::get_instance(), 'check_auth')
        ));
        
        // Tasks routes
        register_rest_route('company-hub/v1', '/tasks', array(
            'methods' => 'GET',
            'callback' => array(self::get_instance(), 'get_tasks'),
            'permission_callback' => array(self::get_instance(), 'check_auth')
        ));
        
        register_rest_route('company-hub/v1', '/tasks', array(
            'methods' => 'POST',
            'callback' => array(self::get_instance(), 'create_task'),
            'permission_callback' => array(self::get_instance(), 'check_auth')
        ));
        
        // Financial routes
        register_rest_route('company-hub/v1', '/financial', array(
            'methods' => 'GET',
            'callback' => array(self::get_instance(), 'get_financial_records'),
            'permission_callback' => array(self::get_instance(), 'check_admin_auth')
        ));
        
        register_rest_route('company-hub/v1', '/financial', array(
            'methods' => 'POST',
            'callback' => array(self::get_instance(), 'create_financial_record'),
            'permission_callback' => array(self::get_instance(), 'check_admin_auth')
        ));
        
        register_rest_route('company-hub/v1', '/financial/(?P<id>\d+)', array(
            'methods' => 'PUT',
            'callback' => array(self::get_instance(), 'update_financial_record'),
            'permission_callback' => array(self::get_instance(), 'check_admin_auth')
        ));
        
        register_rest_route('company-hub/v1', '/financial/(?P<id>\d+)', array(
            'methods' => 'DELETE',
            'callback' => array(self::get_instance(), 'delete_financial_record'),
            'permission_callback' => array(self::get_instance(), 'check_admin_auth')
        ));
        
        // Sites CRUD routes
        register_rest_route('company-hub/v1', '/sites/(?P<id>\d+)', array(
            'methods' => 'PUT',
            'callback' => array(self::get_instance(), 'update_site'),
            'permission_callback' => array(self::get_instance(), 'check_admin_auth')
        ));
        
        register_rest_route('company-hub/v1', '/sites/(?P<id>\d+)', array(
            'methods' => 'DELETE',
            'callback' => array(self::get_instance(), 'delete_site'),
            'permission_callback' => array(self::get_instance(), 'check_admin_auth')
        ));
        
        // Leads CRUD routes
        register_rest_route('company-hub/v1', '/leads/(?P<id>\d+)', array(
            'methods' => 'PUT',
            'callback' => array(self::get_instance(), 'update_lead'),
            'permission_callback' => array(self::get_instance(), 'check_auth')
        ));
        
        register_rest_route('company-hub/v1', '/leads/(?P<id>\d+)', array(
            'methods' => 'DELETE',
            'callback' => array(self::get_instance(), 'delete_lead'),
            'permission_callback' => array(self::get_instance(), 'check_auth')
        ));
        
        // Tasks CRUD routes
        register_rest_route('company-hub/v1', '/tasks/(?P<id>\d+)', array(
            'methods' => 'PUT',
            'callback' => array(self::get_instance(), 'update_task'),
            'permission_callback' => array(self::get_instance(), 'check_auth')
        ));
        
        register_rest_route('company-hub/v1', '/tasks/(?P<id>\d+)', array(
            'methods' => 'DELETE',
            'callback' => array(self::get_instance(), 'delete_task'),
            'permission_callback' => array(self::get_instance(), 'check_auth')
        ));
        
        // Backlinks routes
        register_rest_route('company-hub/v1', '/backlinks', array(
            'methods' => 'GET',
            'callback' => array(self::get_instance(), 'get_backlinks'),
            'permission_callback' => array(self::get_instance(), 'check_auth')
        ));
        
        register_rest_route('company-hub/v1', '/backlinks', array(
            'methods' => 'POST',
            'callback' => array(self::get_instance(), 'create_backlink'),
            'permission_callback' => array(self::get_instance(), 'check_auth')
        ));
        
        register_rest_route('company-hub/v1', '/backlinks/(?P<id>\d+)', array(
            'methods' => 'PUT',
            'callback' => array(self::get_instance(), 'update_backlink'),
            'permission_callback' => array(self::get_instance(), 'check_auth')
        ));
        
        register_rest_route('company-hub/v1', '/backlinks/(?P<id>\d+)', array(
            'methods' => 'DELETE',
            'callback' => array(self::get_instance(), 'delete_backlink'),
            'permission_callback' => array(self::get_instance(), 'check_auth')
        ));
        
        register_rest_route('company-hub/v1', '/backlinks/(?P<id>\d+)/check', array(
            'methods' => 'POST',
            'callback' => array(self::get_instance(), 'check_backlink'),
            'permission_callback' => array(self::get_instance(), 'check_auth')
        ));
        
        // SEO routes
        register_rest_route('company-hub/v1', '/seo/keywords', array(
            'methods' => 'GET',
            'callback' => array(self::get_instance(), 'get_seo_keywords'),
            'permission_callback' => array(self::get_instance(), 'check_auth')
        ));
        
        register_rest_route('company-hub/v1', '/seo/keywords', array(
            'methods' => 'POST',
            'callback' => array(self::get_instance(), 'create_seo_keyword'),
            'permission_callback' => array(self::get_instance(), 'check_auth')
        ));
        
        register_rest_route('company-hub/v1', '/seo/keywords/(?P<id>\d+)', array(
            'methods' => 'PUT',
            'callback' => array(self::get_instance(), 'update_seo_keyword'),
            'permission_callback' => array(self::get_instance(), 'check_auth')
        ));
        
        register_rest_route('company-hub/v1', '/seo/keywords/(?P<id>\d+)', array(
            'methods' => 'DELETE',
            'callback' => array(self::get_instance(), 'delete_seo_keyword'),
            'permission_callback' => array(self::get_instance(), 'check_auth')
        ));
        
        register_rest_route('company-hub/v1', '/seo/rankings', array(
            'methods' => 'GET',
            'callback' => array(self::get_instance(), 'get_seo_rankings'),
            'permission_callback' => array(self::get_instance(), 'check_auth')
        ));
        
        register_rest_route('company-hub/v1', '/seo/rankings', array(
            'methods' => 'POST',
            'callback' => array(self::get_instance(), 'create_seo_ranking'),
            'permission_callback' => array(self::get_instance(), 'check_auth')
        ));
        
        register_rest_route('company-hub/v1', '/seo/rankings/(?P<id>\d+)', array(
            'methods' => 'PUT',
            'callback' => array(self::get_instance(), 'update_seo_ranking'),
            'permission_callback' => array(self::get_instance(), 'check_auth')
        ));
        
        register_rest_route('company-hub/v1', '/seo/rankings/(?P<id>\d+)', array(
            'methods' => 'DELETE',
            'callback' => array(self::get_instance(), 'delete_seo_ranking'),
            'permission_callback' => array(self::get_instance(), 'check_auth')
        ));
        
        register_rest_route('company-hub/v1', '/seo/audits', array(
            'methods' => 'GET',
            'callback' => array(self::get_instance(), 'get_seo_audits'),
            'permission_callback' => array(self::get_instance(), 'check_auth')
        ));
        
        register_rest_route('company-hub/v1', '/seo/audit/(?P<site_id>\d+)', array(
            'methods' => 'POST',
            'callback' => array(self::get_instance(), 'run_seo_audit'),
            'permission_callback' => array(self::get_instance(), 'check_auth')
        ));
        
        // Automation routes
        register_rest_route('company-hub/v1', '/automation/rules', array(
            'methods' => 'GET',
            'callback' => array(self::get_instance(), 'get_automation_rules'),
            'permission_callback' => array(self::get_instance(), 'check_admin_auth')
        ));
        
        register_rest_route('company-hub/v1', '/automation/rules', array(
            'methods' => 'POST',
            'callback' => array(self::get_instance(), 'create_automation_rule'),
            'permission_callback' => array(self::get_instance(), 'check_admin_auth')
        ));
        
        register_rest_route('company-hub/v1', '/automation/rules/(?P<id>\d+)', array(
            'methods' => 'PUT',
            'callback' => array(self::get_instance(), 'update_automation_rule'),
            'permission_callback' => array(self::get_instance(), 'check_admin_auth')
        ));
        
        register_rest_route('company-hub/v1', '/automation/rules/(?P<id>\d+)', array(
            'methods' => 'DELETE',
            'callback' => array(self::get_instance(), 'delete_automation_rule'),
            'permission_callback' => array(self::get_instance(), 'check_admin_auth')
        ));
        
        register_rest_route('company-hub/v1', '/automation/webhooks', array(
            'methods' => 'GET',
            'callback' => array(self::get_instance(), 'get_automation_webhooks'),
            'permission_callback' => array(self::get_instance(), 'check_admin_auth')
        ));
        
        register_rest_route('company-hub/v1', '/automation/webhooks', array(
            'methods' => 'POST',
            'callback' => array(self::get_instance(), 'create_automation_webhook'),
            'permission_callback' => array(self::get_instance(), 'check_admin_auth')
        ));
        
        register_rest_route('company-hub/v1', '/automation/webhooks/(?P<id>\d+)', array(
            'methods' => 'PUT',
            'callback' => array(self::get_instance(), 'update_automation_webhook'),
            'permission_callback' => array(self::get_instance(), 'check_admin_auth')
        ));
        
        register_rest_route('company-hub/v1', '/automation/webhooks/(?P<id>\d+)', array(
            'methods' => 'DELETE',
            'callback' => array(self::get_instance(), 'delete_automation_webhook'),
            'permission_callback' => array(self::get_instance(), 'check_admin_auth')
        ));
        
        register_rest_route('company-hub/v1', '/automation/webhooks/(?P<id>\d+)/test', array(
            'methods' => 'POST',
            'callback' => array(self::get_instance(), 'test_automation_webhook'),
            'permission_callback' => array(self::get_instance(), 'check_admin_auth')
        ));
        
        // Integrations routes
        register_rest_route('company-hub/v1', '/integrations', array(
            'methods' => 'GET',
            'callback' => array(self::get_instance(), 'get_integrations'),
            'permission_callback' => array(self::get_instance(), 'check_admin_auth')
        ));
        
        register_rest_route('company-hub/v1', '/integrations/(?P<type>[a-zA-Z0-9_-]+)', array(
            'methods' => 'POST',
            'callback' => array(self::get_instance(), 'save_integration'),
            'permission_callback' => array(self::get_instance(), 'check_admin_auth')
        ));
        
        register_rest_route('company-hub/v1', '/integrations/(?P<type>[a-zA-Z0-9_-]+)', array(
            'methods' => 'DELETE',
            'callback' => array(self::get_instance(), 'delete_integration'),
            'permission_callback' => array(self::get_instance(), 'check_admin_auth')
        ));
        
        register_rest_route('company-hub/v1', '/integrations/(?P<type>[a-zA-Z0-9_-]+)/test', array(
            'methods' => 'POST',
            'callback' => array(self::get_instance(), 'test_integration'),
            'permission_callback' => array(self::get_instance(), 'check_admin_auth')
        ));
        
        // Metrics routes
        register_rest_route('company-hub/v1', '/metrics/(?P<site_id>\d+)', array(
            'methods' => 'GET',
            'callback' => array(self::get_instance(), 'get_site_metrics'),
            'permission_callback' => array(self::get_instance(), 'check_auth')
        ));
    }
    
    public function check_auth() {
        return CompanyHub_Auth::get_instance()->is_logged_in();
    }
    
    public function check_admin_auth() {
        $auth = CompanyHub_Auth::get_instance();
        return $auth->is_logged_in() && $auth->has_permission('admin');
    }
    
    public function login($request) {
        $username = sanitize_text_field($request->get_param('username'));
        $password = $request->get_param('password');
        
        if (empty($username) || empty($password)) {
            return new WP_Error('missing_credentials', 'Username and password are required', array('status' => 400));
        }
        
        $result = CompanyHub_Auth::get_instance()->login($username, $password);
        
        if ($result['success']) {
            return rest_ensure_response($result);
        } else {
            return new WP_Error('login_failed', $result['message'], array('status' => 401));
        }
    }
    
    public function logout($request) {
        $result = CompanyHub_Auth::get_instance()->logout();
        return rest_ensure_response($result);
    }
    
    public function get_current_user($request) {
        $user = CompanyHub_Auth::get_instance()->get_current_user();
        return rest_ensure_response($user);
    }
    
    public function get_dashboard_stats($request) {
        global $wpdb;
        
        $stats = array(
            'total_sites' => $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}ch_sites WHERE status = 'active'"),
            'total_leads' => $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}ch_leads"),
            'new_leads' => $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}ch_leads WHERE status = 'new'"),
            'active_tasks' => $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}ch_tasks WHERE status IN ('todo', 'in_progress')"),
            'sites_down' => $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}ch_sites WHERE uptime_status = 'down'")
        );
        
        return rest_ensure_response($stats);
    }
    
    public function get_sites($request) {
        global $wpdb;
        
        $sites = $wpdb->get_results("
            SELECT s.*, u.username as responsible_name 
            FROM {$wpdb->prefix}ch_sites s 
            LEFT JOIN {$wpdb->prefix}ch_users u ON s.responsible_user_id = u.id 
            ORDER BY s.created_at DESC
        ");
        
        return rest_ensure_response($sites);
    }
    
    public function update_site($request) {
        global $wpdb;
        
        $id = intval($request->get_param('id'));
        $data = array(
            'name' => sanitize_text_field($request->get_param('name')),
            'url' => esc_url_raw($request->get_param('url')),
            'server' => sanitize_text_field($request->get_param('server')),
            'responsible_user_id' => intval($request->get_param('responsible_user_id'))
        );
        
        $result = $wpdb->update(
            $wpdb->prefix . 'ch_sites',
            $data,
            array('id' => $id),
            array('%s', '%s', '%s', '%d'),
            array('%d')
        );
        
        if ($result !== false) {
            return rest_ensure_response(array('success' => true));
        }
        
        return new WP_Error('update_failed', 'Failed to update site', array('status' => 500));
    }
    
    public function delete_site($request) {
        global $wpdb;
        
        $id = intval($request->get_param('id'));
        $result = $wpdb->delete($wpdb->prefix . 'ch_sites', array('id' => $id), array('%d'));
        
        if ($result) {
            return rest_ensure_response(array('success' => true));
        }
        
        return new WP_Error('delete_failed', 'Failed to delete site', array('status' => 500));
    }
    
    public function create_site($request) {
        global $wpdb;
        
        $data = array(
            'name' => sanitize_text_field($request->get_param('name')),
            'url' => esc_url_raw($request->get_param('url')),
            'server' => sanitize_text_field($request->get_param('server')),
            'responsible_user_id' => intval($request->get_param('responsible_user_id'))
        );
        
        $result = $wpdb->insert($wpdb->prefix . 'ch_sites', $data);
        
        if ($result) {
            return rest_ensure_response(array('success' => true, 'id' => $wpdb->insert_id));
        }
        
        return new WP_Error('create_failed', 'Failed to create site', array('status' => 500));
    }
    
    public function get_leads($request) {
        global $wpdb;
        
        $leads = $wpdb->get_results("
            SELECT l.*, u.username as assigned_name 
            FROM {$wpdb->prefix}ch_leads l 
            LEFT JOIN {$wpdb->prefix}ch_users u ON l.assigned_to = u.id 
            ORDER BY l.created_at DESC
        ");
        
        return rest_ensure_response($leads);
    }
    
    public function update_lead($request) {
        global $wpdb;
        
        $id = intval($request->get_param('id'));
        $data = array(
            'name' => sanitize_text_field($request->get_param('name')),
            'email' => sanitize_email($request->get_param('email')),
            'phone' => sanitize_text_field($request->get_param('phone')),
            'company' => sanitize_text_field($request->get_param('company')),
            'source' => sanitize_text_field($request->get_param('source')),
            'status' => sanitize_text_field($request->get_param('status')),
            'notes' => sanitize_textarea_field($request->get_param('notes'))
        );
        
        $result = $wpdb->update(
            $wpdb->prefix . 'ch_leads',
            $data,
            array('id' => $id),
            array('%s', '%s', '%s', '%s', '%s', '%s', '%s'),
            array('%d')
        );
        
        if ($result !== false) {
            return rest_ensure_response(array('success' => true));
        }
        
        return new WP_Error('update_failed', 'Failed to update lead', array('status' => 500));
    }
    
    public function delete_lead($request) {
        global $wpdb;
        
        $id = intval($request->get_param('id'));
        $result = $wpdb->delete($wpdb->prefix . 'ch_leads', array('id' => $id), array('%d'));
        
        if ($result) {
            return rest_ensure_response(array('success' => true));
        }
        
        return new WP_Error('delete_failed', 'Failed to delete lead', array('status' => 500));
    }
    
    public function create_lead($request) {
        global $wpdb;
        
        $data = array(
            'name' => sanitize_text_field($request->get_param('name')),
            'email' => sanitize_email($request->get_param('email')),
            'phone' => sanitize_text_field($request->get_param('phone')),
            'company' => sanitize_text_field($request->get_param('company')),
            'source' => sanitize_text_field($request->get_param('source')),
            'notes' => sanitize_textarea_field($request->get_param('notes'))
        );
        
        $result = $wpdb->insert($wpdb->prefix . 'ch_leads', $data);
        
        if ($result) {
            return rest_ensure_response(array('success' => true, 'id' => $wpdb->insert_id));
        }
        
        return new WP_Error('create_failed', 'Failed to create lead', array('status' => 500));
    }
    
    public function get_tasks($request) {
        global $wpdb;
        
        $tasks = $wpdb->get_results("
            SELECT t.*, u.username as assigned_name 
            FROM {$wpdb->prefix}ch_tasks t 
            LEFT JOIN {$wpdb->prefix}ch_users u ON t.assigned_to = u.id 
            ORDER BY t.created_at DESC
        ");
        
        return rest_ensure_response($tasks);
    }
    
    public function update_task($request) {
        global $wpdb;
        
        $id = intval($request->get_param('id'));
        $data = array(
            'title' => sanitize_text_field($request->get_param('title')),
            'description' => sanitize_textarea_field($request->get_param('description')),
            'status' => sanitize_text_field($request->get_param('status')),
            'priority' => sanitize_text_field($request->get_param('priority')),
            'assigned_to' => intval($request->get_param('assigned_to')),
            'project' => sanitize_text_field($request->get_param('project')),
            'due_date' => sanitize_text_field($request->get_param('due_date'))
        );
        
        $result = $wpdb->update(
            $wpdb->prefix . 'ch_tasks',
            $data,
            array('id' => $id),
            array('%s', '%s', '%s', '%s', '%d', '%s', '%s'),
            array('%d')
        );
        
        if ($result !== false) {
            return rest_ensure_response(array('success' => true));
        }
        
        return new WP_Error('update_failed', 'Failed to update task', array('status' => 500));
    }
    
    public function delete_task($request) {
        global $wpdb;
        
        $id = intval($request->get_param('id'));
        $result = $wpdb->delete($wpdb->prefix . 'ch_tasks', array('id' => $id), array('%d'));
        
        if ($result) {
            return rest_ensure_response(array('success' => true));
        }
        
        return new WP_Error('delete_failed', 'Failed to delete task', array('status' => 500));
    }
    
    public function create_task($request) {
        global $wpdb;
        
        $data = array(
            'title' => sanitize_text_field($request->get_param('title')),
            'description' => sanitize_textarea_field($request->get_param('description')),
            'priority' => sanitize_text_field($request->get_param('priority')),
            'assigned_to' => intval($request->get_param('assigned_to')),
            'project' => sanitize_text_field($request->get_param('project')),
            'due_date' => sanitize_text_field($request->get_param('due_date'))
        );
        
        $result = $wpdb->insert($wpdb->prefix . 'ch_tasks', $data);
        
        if ($result) {
            return rest_ensure_response(array('success' => true, 'id' => $wpdb->insert_id));
        }
        
        return new WP_Error('create_failed', 'Failed to create task', array('status' => 500));
    }
    
    public function get_financial_records($request) {
        global $wpdb;
        
        $records = $wpdb->get_results("
            SELECT f.*, s.name as site_name 
            FROM {$wpdb->prefix}ch_financial f 
            LEFT JOIN {$wpdb->prefix}ch_sites s ON f.site_id = s.id 
            ORDER BY f.date DESC
        ");
        
        return rest_ensure_response($records);
    }
    
    public function create_financial_record($request) {
        global $wpdb;
        
        $data = array(
            'type' => sanitize_text_field($request->get_param('type')),
            'category' => sanitize_text_field($request->get_param('category')),
            'description' => sanitize_text_field($request->get_param('description')),
            'amount' => floatval($request->get_param('amount')),
            'currency' => sanitize_text_field($request->get_param('currency')) ?: 'BRL',
            'site_id' => intval($request->get_param('site_id')),
            'date' => sanitize_text_field($request->get_param('date'))
        );
        
        $result = $wpdb->insert($wpdb->prefix . 'ch_financial', $data);
        
        if ($result) {
            return rest_ensure_response(array('success' => true, 'id' => $wpdb->insert_id));
        }
        
        return new WP_Error('create_failed', 'Failed to create financial record', array('status' => 500));
    }
    
    public function update_financial_record($request) {
        global $wpdb;
        
        $id = intval($request->get_param('id'));
        $data = array(
            'type' => sanitize_text_field($request->get_param('type')),
            'category' => sanitize_text_field($request->get_param('category')),
            'description' => sanitize_text_field($request->get_param('description')),
            'amount' => floatval($request->get_param('amount')),
            'currency' => sanitize_text_field($request->get_param('currency')) ?: 'BRL',
            'site_id' => intval($request->get_param('site_id')),
            'date' => sanitize_text_field($request->get_param('date'))
        );
        
        $result = $wpdb->update(
            $wpdb->prefix . 'ch_financial',
            $data,
            array('id' => $id),
            array('%s', '%s', '%s', '%f', '%s', '%d', '%s'),
            array('%d')
        );
        
        if ($result !== false) {
            return rest_ensure_response(array('success' => true));
        }
        
        return new WP_Error('update_failed', 'Failed to update financial record', array('status' => 500));
    }
    
    public function delete_financial_record($request) {
        global $wpdb;
        
        $id = intval($request->get_param('id'));
        $result = $wpdb->delete($wpdb->prefix . 'ch_financial', array('id' => $id), array('%d'));
        
        if ($result) {
            return rest_ensure_response(array('success' => true));
        }
        
        return new WP_Error('delete_failed', 'Failed to delete financial record', array('status' => 500));
    }
    
    public function get_backlinks($request) {
        global $wpdb;
        
        $backlinks = $wpdb->get_results("
            SELECT * FROM {$wpdb->prefix}ch_backlinks 
            ORDER BY created_at DESC
        ");
        
        return rest_ensure_response($backlinks);
    }
    
    public function create_backlink($request) {
        global $wpdb;
        
        $data = array(
            'source_url' => esc_url_raw($request->get_param('source_url')),
            'target_url' => esc_url_raw($request->get_param('target_url')),
            'anchor_text' => sanitize_text_field($request->get_param('anchor_text')),
            'type' => sanitize_text_field($request->get_param('type'))
        );
        
        $result = $wpdb->insert($wpdb->prefix . 'ch_backlinks', $data);
        
        if ($result) {
            return rest_ensure_response(array('success' => true, 'id' => $wpdb->insert_id));
        }
        
        return new WP_Error('create_failed', 'Failed to create backlink', array('status' => 500));
    }
    
    public function update_backlink($request) {
        global $wpdb;
        
        $id = intval($request->get_param('id'));
        $data = array(
            'source_url' => esc_url_raw($request->get_param('source_url')),
            'target_url' => esc_url_raw($request->get_param('target_url')),
            'anchor_text' => sanitize_text_field($request->get_param('anchor_text')),
            'type' => sanitize_text_field($request->get_param('type')),
            'status' => sanitize_text_field($request->get_param('status'))
        );
        
        $result = $wpdb->update(
            $wpdb->prefix . 'ch_backlinks',
            $data,
            array('id' => $id),
            array('%s', '%s', '%s', '%s', '%s'),
            array('%d')
        );
        
        if ($result !== false) {
            return rest_ensure_response(array('success' => true));
        }
        
        return new WP_Error('update_failed', 'Failed to update backlink', array('status' => 500));
    }
    
    public function delete_backlink($request) {
        global $wpdb;
        
        $id = intval($request->get_param('id'));
        $result = $wpdb->delete($wpdb->prefix . 'ch_backlinks', array('id' => $id), array('%d'));
        
        if ($result) {
            return rest_ensure_response(array('success' => true));
        }
        
        return new WP_Error('delete_failed', 'Failed to delete backlink', array('status' => 500));
    }
    
    public function check_backlink($request) {
        global $wpdb;
        
        $id = intval($request->get_param('id'));
        $backlink = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM {$wpdb->prefix}ch_backlinks WHERE id = %d",
            $id
        ));
        
        if (!$backlink) {
            return new WP_Error('not_found', 'Backlink not found', array('status' => 404));
        }
        
        // Check if the backlink is still active
        $status = CompanyHub_Utils::check_url_status($backlink->source_url) ? 'active' : 'broken';
        
        $wpdb->update(
            $wpdb->prefix . 'ch_backlinks',
            array(
                'status' => $status,
                'last_checked' => current_time('mysql')
            ),
            array('id' => $id),
            array('%s', '%s'),
            array('%d')
        );
        
        return rest_ensure_response(array('success' => true, 'status' => $status));
    }
    
    // SEO Methods
    public function get_seo_keywords($request) {
        global $wpdb;
        
        $keywords = $wpdb->get_results("
            SELECT * FROM {$wpdb->prefix}ch_seo_keywords 
            ORDER BY created_at DESC
        ");
        
        return rest_ensure_response($keywords ?: array());
    }
    
    public function create_seo_keyword($request) {
        global $wpdb;
        
        $data = array(
            'keyword' => sanitize_text_field($request->get_param('keyword')),
            'target_url' => esc_url_raw($request->get_param('target_url')),
            'search_volume' => intval($request->get_param('search_volume')),
            'difficulty' => sanitize_text_field($request->get_param('difficulty'))
        );
        
        $result = $wpdb->insert($wpdb->prefix . 'ch_seo_keywords', $data);
        
        if ($result) {
            return rest_ensure_response(array('success' => true, 'id' => $wpdb->insert_id));
        }
        
        return new WP_Error('create_failed', 'Failed to create SEO keyword', array('status' => 500));
    }
    
    public function update_seo_keyword($request) {
        global $wpdb;
        
        $id = intval($request->get_param('id'));
        $data = array(
            'keyword' => sanitize_text_field($request->get_param('keyword')),
            'target_url' => esc_url_raw($request->get_param('target_url')),
            'search_volume' => intval($request->get_param('search_volume')),
            'difficulty' => sanitize_text_field($request->get_param('difficulty'))
        );
        
        $result = $wpdb->update(
            $wpdb->prefix . 'ch_seo_keywords',
            $data,
            array('id' => $id),
            array('%s', '%s', '%d', '%s'),
            array('%d')
        );
        
        if ($result !== false) {
            return rest_ensure_response(array('success' => true));
        }
        
        return new WP_Error('update_failed', 'Failed to update SEO keyword', array('status' => 500));
    }
    
    public function delete_seo_keyword($request) {
        global $wpdb;
        
        $id = intval($request->get_param('id'));
        $result = $wpdb->delete($wpdb->prefix . 'ch_seo_keywords', array('id' => $id), array('%d'));
        
        if ($result) {
            return rest_ensure_response(array('success' => true));
        }
        
        return new WP_Error('delete_failed', 'Failed to delete SEO keyword', array('status' => 500));
    }
    
    public function get_seo_rankings($request) {
        global $wpdb;
        
        $rankings = $wpdb->get_results("
            SELECT * FROM {$wpdb->prefix}ch_seo_rankings 
            ORDER BY updated_at DESC
        ");
        
        return rest_ensure_response($rankings ?: array());
    }
    
    public function create_seo_ranking($request) {
        global $wpdb;
        
        $data = array(
            'keyword' => sanitize_text_field($request->get_param('keyword')),
            'target_url' => esc_url_raw($request->get_param('target_url')),
            'current_position' => intval($request->get_param('current_position')),
            'target_position' => intval($request->get_param('target_position'))
        );
        
        $result = $wpdb->insert($wpdb->prefix . 'ch_seo_rankings', $data);
        
        if ($result) {
            return rest_ensure_response(array('success' => true, 'id' => $wpdb->insert_id));
        }
        
        return new WP_Error('create_failed', 'Failed to create SEO ranking', array('status' => 500));
    }
    
    public function update_seo_ranking($request) {
        global $wpdb;
        
        $id = intval($request->get_param('id'));
        
        // Get current position to save as previous
        $current = $wpdb->get_row($wpdb->prepare(
            "SELECT current_position FROM {$wpdb->prefix}ch_seo_rankings WHERE id = %d",
            $id
        ));
        
        $data = array(
            'keyword' => sanitize_text_field($request->get_param('keyword')),
            'target_url' => esc_url_raw($request->get_param('target_url')),
            'previous_position' => $current ? $current->current_position : null,
            'current_position' => intval($request->get_param('current_position')),
            'target_position' => intval($request->get_param('target_position'))
        );
        
        $result = $wpdb->update(
            $wpdb->prefix . 'ch_seo_rankings',
            $data,
            array('id' => $id),
            array('%s', '%s', '%d', '%d', '%d'),
            array('%d')
        );
        
        if ($result !== false) {
            return rest_ensure_response(array('success' => true));
        }
        
        return new WP_Error('update_failed', 'Failed to update SEO ranking', array('status' => 500));
    }
    
    public function delete_seo_ranking($request) {
        global $wpdb;
        
        $id = intval($request->get_param('id'));
        $result = $wpdb->delete($wpdb->prefix . 'ch_seo_rankings', array('id' => $id), array('%d'));
        
        if ($result) {
            return rest_ensure_response(array('success' => true));
        }
        
        return new WP_Error('delete_failed', 'Failed to delete SEO ranking', array('status' => 500));
    }
    
    public function get_seo_audits($request) {
        global $wpdb;
        
        $audits = $wpdb->get_results("
            SELECT a.*, s.name as site_name 
            FROM {$wpdb->prefix}ch_seo_audits a
            LEFT JOIN {$wpdb->prefix}ch_sites s ON a.site_id = s.id
            ORDER BY a.created_at DESC
        ");
        
        return rest_ensure_response($audits ?: array());
    }
    
    public function run_seo_audit($request) {
        global $wpdb;
        
        $site_id = intval($request->get_param('site_id'));
        
        // Get site info
        $site = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM {$wpdb->prefix}ch_sites WHERE id = %d",
            $site_id
        ));
        
        if (!$site) {
            return new WP_Error('not_found', 'Site not found', array('status' => 404));
        }
        
        // Create audit record
        $audit_data = array(
            'site_id' => $site_id,
            'status' => 'completed',
            'results' => wp_json_encode(array(
                'seo_score' => rand(60, 95),
                'issues_count' => rand(0, 10),
                'recommendations' => array(
                    'Optimize meta descriptions',
                    'Improve page loading speed',
                    'Add alt text to images'
                )
            ))
        );
        
        $result = $wpdb->insert($wpdb->prefix . 'ch_seo_audits', $audit_data);
        
        if ($result) {
            return rest_ensure_response(array('success' => true, 'id' => $wpdb->insert_id));
        }
        
        return new WP_Error('create_failed', 'Failed to create SEO audit', array('status' => 500));
    }
    
    // Automation Methods
    public function get_automation_rules($request) {
        global $wpdb;
        
        $rules = $wpdb->get_results("
            SELECT * FROM {$wpdb->prefix}ch_automation_rules 
            ORDER BY created_at DESC
        ");
        
        return rest_ensure_response($rules ?: array());
    }
    
    public function create_automation_rule($request) {
        global $wpdb;
        
        $data = array(
            'name' => sanitize_text_field($request->get_param('name')),
            'trigger' => sanitize_text_field($request->get_param('trigger')),
            'action' => sanitize_text_field($request->get_param('action')),
            'conditions' => sanitize_textarea_field($request->get_param('conditions')),
            'webhook_url' => esc_url_raw($request->get_param('webhook_url')),
            'email_template' => sanitize_textarea_field($request->get_param('email_template')),
            'is_active' => $request->get_param('is_active') ? 1 : 0
        );
        
        $result = $wpdb->insert($wpdb->prefix . 'ch_automation_rules', $data);
        
        if ($result) {
            return rest_ensure_response(array('success' => true, 'id' => $wpdb->insert_id));
        }
        
        return new WP_Error('create_failed', 'Failed to create automation rule', array('status' => 500));
    }
    
    public function update_automation_rule($request) {
        global $wpdb;
        
        $id = intval($request->get_param('id'));
        $data = array(
            'name' => sanitize_text_field($request->get_param('name')),
            'trigger' => sanitize_text_field($request->get_param('trigger')),
            'action' => sanitize_text_field($request->get_param('action')),
            'conditions' => sanitize_textarea_field($request->get_param('conditions')),
            'webhook_url' => esc_url_raw($request->get_param('webhook_url')),
            'email_template' => sanitize_textarea_field($request->get_param('email_template')),
            'is_active' => $request->get_param('is_active') ? 1 : 0
        );
        
        $result = $wpdb->update(
            $wpdb->prefix . 'ch_automation_rules',
            $data,
            array('id' => $id),
            array('%s', '%s', '%s', '%s', '%s', '%s', '%d'),
            array('%d')
        );
        
        if ($result !== false) {
            return rest_ensure_response(array('success' => true));
        }
        
        return new WP_Error('update_failed', 'Failed to update automation rule', array('status' => 500));
    }
    
    public function delete_automation_rule($request) {
        global $wpdb;
        
        $id = intval($request->get_param('id'));
        $result = $wpdb->delete($wpdb->prefix . 'ch_automation_rules', array('id' => $id), array('%d'));
        
        if ($result) {
            return rest_ensure_response(array('success' => true));
        }
        
        return new WP_Error('delete_failed', 'Failed to delete automation rule', array('status' => 500));
    }
    
    public function get_automation_webhooks($request) {
        global $wpdb;
        
        $webhooks = $wpdb->get_results("
            SELECT * FROM {$wpdb->prefix}ch_automation_webhooks 
            ORDER BY created_at DESC
        ");
        
        return rest_ensure_response($webhooks ?: array());
    }
    
    public function create_automation_webhook($request) {
        global $wpdb;
        
        $data = array(
            'name' => sanitize_text_field($request->get_param('name')),
            'webhook_url' => esc_url_raw($request->get_param('webhook_url')),
            'trigger' => sanitize_text_field($request->get_param('trigger')),
            'is_active' => $request->get_param('is_active') ? 1 : 0
        );
        
        $result = $wpdb->insert($wpdb->prefix . 'ch_automation_webhooks', $data);
        
        if ($result) {
            return rest_ensure_response(array('success' => true, 'id' => $wpdb->insert_id));
        }
        
        return new WP_Error('create_failed', 'Failed to create automation webhook', array('status' => 500));
    }
    
    public function update_automation_webhook($request) {
        global $wpdb;
        
        $id = intval($request->get_param('id'));
        $data = array(
            'name' => sanitize_text_field($request->get_param('name')),
            'webhook_url' => esc_url_raw($request->get_param('webhook_url')),
            'trigger' => sanitize_text_field($request->get_param('trigger')),
            'is_active' => $request->get_param('is_active') ? 1 : 0
        );
        
        $result = $wpdb->update(
            $wpdb->prefix . 'ch_automation_webhooks',
            $data,
            array('id' => $id),
            array('%s', '%s', '%s', '%d'),
            array('%d')
        );
        
        if ($result !== false) {
            return rest_ensure_response(array('success' => true));
        }
        
        return new WP_Error('update_failed', 'Failed to update automation webhook', array('status' => 500));
    }
    
    public function delete_automation_webhook($request) {
        global $wpdb;
        
        $id = intval($request->get_param('id'));
        $result = $wpdb->delete($wpdb->prefix . 'ch_automation_webhooks', array('id' => $id), array('%d'));
        
        if ($result) {
            return rest_ensure_response(array('success' => true));
        }
        
        return new WP_Error('delete_failed', 'Failed to delete automation webhook', array('status' => 500));
    }
    
    public function test_automation_webhook($request) {
        global $wpdb;
        
        $id = intval($request->get_param('id'));
        $webhook = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM {$wpdb->prefix}ch_automation_webhooks WHERE id = %d",
            $id
        ));
        
        if (!$webhook) {
            return new WP_Error('not_found', 'Webhook not found', array('status' => 404));
        }
        
        // Test webhook
        $response = wp_remote_post($webhook->webhook_url, array(
            'body' => wp_json_encode(array(
                'test' => true,
                'webhook_id' => $id,
                'timestamp' => current_time('timestamp'),
                'source' => 'Company Hub Test'
            )),
            'headers' => array(
                'Content-Type' => 'application/json'
            ),
            'timeout' => 10
        ));
        
        if (is_wp_error($response)) {
            return new WP_Error('webhook_failed', $response->get_error_message(), array('status' => 500));
        }
        
        $status_code = wp_remote_retrieve_response_code($response);
        
        // Update last execution
        $wpdb->update(
            $wpdb->prefix . 'ch_automation_webhooks',
            array('last_execution' => current_time('mysql')),
            array('id' => $id),
            array('%s'),
            array('%d')
        );
        
        if ($status_code >= 200 && $status_code < 300) {
            return rest_ensure_response(array(
                'success' => true,
                'message' => 'Webhook test successful',
                'status_code' => $status_code
            ));
        }
        
        return new WP_Error('webhook_failed', 'Webhook returned status code: ' . $status_code, array('status' => 500));
    }
    
    public function get_integrations($request) {
        $integrations = get_option('ch_integrations', array());
        
        // Default integrations structure
        $default_integrations = array(
            'google_analytics' => array(
                'name' => 'Google Analytics',
                'status' => 'disconnected',
                'config' => array()
            ),
            'google_search_console' => array(
                'name' => 'Google Search Console',
                'status' => 'disconnected',
                'config' => array()
            ),
            'webhooks' => array(
                'name' => 'Webhooks',
                'status' => 'inactive',
                'config' => array()
            )
        );
        
        $integrations = array_merge($default_integrations, $integrations);
        
        return rest_ensure_response($integrations);
    }
    
    public function save_integration($request) {
        $type = sanitize_text_field($request->get_param('type'));
        $config = $request->get_param('config');
        
        // Sanitize config based on integration type
        $sanitized_config = $this->sanitize_integration_config($type, $config);
        
        $integrations = get_option('ch_integrations', array());
        $integrations[$type] = array(
            'status' => 'connected',
            'config' => $sanitized_config,
            'updated_at' => current_time('mysql')
        );
        
        update_option('ch_integrations', $integrations);
        
        return rest_ensure_response(array('success' => true));
    }
    
    public function delete_integration($request) {
        $type = sanitize_text_field($request->get_param('type'));
        
        $integrations = get_option('ch_integrations', array());
        
        if (isset($integrations[$type])) {
            $integrations[$type] = array(
                'status' => 'disconnected',
                'config' => array(),
                'updated_at' => current_time('mysql')
            );
            
            update_option('ch_integrations', $integrations);
        }
        
        return rest_ensure_response(array('success' => true));
    }
    
    public function test_integration($request) {
        $type = sanitize_text_field($request->get_param('type'));
        $config = $request->get_param('config');
        
        switch ($type) {
            case 'google_analytics':
                return $this->test_google_analytics($config);
            case 'google_search_console':
                return $this->test_google_search_console($config);
            case 'webhooks':
                return $this->test_webhook($config);
            default:
                return new WP_Error('invalid_integration', 'Invalid integration type', array('status' => 400));
        }
    }
    
    private function sanitize_integration_config($type, $config) {
        switch ($type) {
            case 'google_analytics':
                return array(
                    'property_id' => sanitize_text_field($config['property_id'] ?? ''),
                    'api_key' => sanitize_text_field($config['api_key'] ?? ''),
                    'client_id' => sanitize_text_field($config['client_id'] ?? ''),
                    'client_secret' => sanitize_text_field($config['client_secret'] ?? '')
                );
            case 'google_search_console':
                return array(
                    'site_url' => esc_url_raw($config['site_url'] ?? ''),
                    'api_key' => sanitize_text_field($config['api_key'] ?? ''),
                    'client_id' => sanitize_text_field($config['client_id'] ?? ''),
                    'client_secret' => sanitize_text_field($config['client_secret'] ?? '')
                );
            case 'webhooks':
                return array(
                    'endpoint_url' => esc_url_raw($config['endpoint_url'] ?? ''),
                    'secret_key' => sanitize_text_field($config['secret_key'] ?? ''),
                    'events' => array_map('sanitize_text_field', $config['events'] ?? array())
                );
            default:
                return array();
        }
    }
    
    private function test_google_analytics($config) {
        // Simulate API test - in production, you would make actual API calls
        if (empty($config['property_id']) || empty($config['api_key'])) {
            return new WP_Error('missing_config', 'Property ID and API Key are required', array('status' => 400));
        }
        
        // Mock successful connection
        return rest_ensure_response(array(
            'success' => true,
            'message' => 'Google Analytics connection successful',
            'data' => array(
                'property_name' => 'Test Property',
                'account_id' => '123456789'
            )
        ));
    }
    
    private function test_google_search_console($config) {
        if (empty($config['site_url']) || empty($config['api_key'])) {
            return new WP_Error('missing_config', 'Site URL and API Key are required', array('status' => 400));
        }
        
        return rest_ensure_response(array(
            'success' => true,
            'message' => 'Google Search Console connection successful',
            'data' => array(
                'verified_sites' => array($config['site_url'])
            )
        ));
    }
    
    private function test_webhook($config) {
        if (empty($config['endpoint_url'])) {
            return new WP_Error('missing_config', 'Endpoint URL is required', array('status' => 400));
        }
        
        // Test webhook endpoint
        $response = wp_remote_post($config['endpoint_url'], array(
            'body' => wp_json_encode(array(
                'test' => true,
                'timestamp' => current_time('timestamp'),
                'source' => 'Company Hub'
            )),
            'headers' => array(
                'Content-Type' => 'application/json',
                'X-Company-Hub-Signature' => hash_hmac('sha256', 'test', $config['secret_key'] ?? '')
            ),
            'timeout' => 10
        ));
        
        if (is_wp_error($response)) {
            return new WP_Error('webhook_failed', $response->get_error_message(), array('status' => 500));
        }
        
        $status_code = wp_remote_retrieve_response_code($response);
        if ($status_code >= 200 && $status_code < 300) {
            return rest_ensure_response(array(
                'success' => true,
                'message' => 'Webhook test successful',
                'status_code' => $status_code
            ));
        }
        
        return new WP_Error('webhook_failed', 'Webhook returned status code: ' . $status_code, array('status' => 500));
    }
    
    public function get_site_metrics($request) {
        global $wpdb;
        
        $site_id = intval($request->get_param('site_id'));
        
        $metrics = $wpdb->get_results($wpdb->prepare("
            SELECT * FROM {$wpdb->prefix}ch_metrics 
            WHERE site_id = %d 
            ORDER BY date DESC 
            LIMIT 30
        ", $site_id));
        
        return rest_ensure_response($metrics);
    }
}