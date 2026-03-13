<?php

namespace SecureNode\Api;

/**
 * Controlador de la API REST de SecureNode
 */
class RestController {

    private $namespace = 'securenode/v1';
    private $auth;

    public function __construct() {
        $this->auth = new Auth();
    }

    public function register() {
        add_action('rest_api_init', [$this, 'register_routes']);
    }

    public function register_routes() {
        // Endpoint para obtener el estado general
        register_rest_route($this->namespace, '/status', [
            'methods' => \WP_REST_Server::READABLE,
            'callback' => [$this, 'get_status'],
            'permission_callback' => [$this->auth, 'validate_request'],
        ]);

        // Endpoint para ejecutar un escaneo remoto
        register_rest_route($this->namespace, '/scan', [
            'methods' => \WP_REST_Server::CREATABLE,
            'callback' => [$this, 'trigger_scan'],
            'permission_callback' => [$this->auth, 'validate_request'],
        ]);

        // Endpoint para actualizar configuraciones
        register_rest_route($this->namespace, '/settings', [
            'methods' => \WP_REST_Server::EDITABLE,
            'callback' => [$this, 'update_settings'],
            'permission_callback' => [$this->auth, 'validate_request'],
        ]);

        // Endpoint para obtener logs
        register_rest_route($this->namespace, '/logs', [
            'methods' => \WP_REST_Server::READABLE,
            'callback' => [$this, 'get_logs'],
            'permission_callback' => [$this->auth, 'validate_request'],
        ]);
    }

    public function get_status($request) {
        return new \WP_REST_Response([
            'site_url' => get_site_url(),
            'wp_version' => get_bloginfo('version'),
            'securenode_version' => SECURENODE_VERSION,
            'health_score' => 85, // Ejemplo
            'last_scan' => get_option('securenode_last_scan_results'),
            'active_modules' => get_option('securenode_active_modules', [])
        ], 200);
    }

    public function trigger_scan($request) {
        $container = \SecureNode\Core\Container::get_instance();
        $scanner = $container->get_module('scanner');

        if ($scanner) {
            $results = $scanner->run_full_scan();
            return new \WP_REST_Response($results, 200);
        }

        return new \WP_REST_Response(['error' => 'Scanner module not found'], 404);
    }

    public function update_settings($request) {
        $params = $request->get_json_params();

        if (isset($params['module']) && isset($params['settings'])) {
            update_option('securenode_settings_' . $params['module'], $params['settings']);
            return new \WP_REST_Response(['success' => true], 200);
        }

        return new \WP_REST_Response(['error' => 'Invalid parameters'], 400);
    }

    public function get_logs($request) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'sn_logs';

        $limit = $request->get_param('limit') ?: 50;
        $offset = $request->get_param('offset') ?: 0;

        $logs = $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM $table_name ORDER BY time DESC LIMIT %d OFFSET %d",
            $limit,
            $offset
        ));

        return new \WP_REST_Response($logs, 200);
    }
}
