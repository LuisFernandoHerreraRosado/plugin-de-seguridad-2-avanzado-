<?php

namespace SecureNode\Admin;

/**
 * Gestión del Panel de Administración en WordPress
 */
class Dashboard {

    public function register() {
        add_action('admin_menu', [$this, 'add_menu_pages']);
        add_action('admin_enqueue_scripts', [$this, 'enqueue_assets']);
        add_action('admin_post_securenode_save_settings', [$this, 'handle_save_settings']);
        add_action('admin_post_securenode_rotate_api_keys', [$this, 'handle_rotate_keys']);
        add_action('wp_ajax_securenode_run_scan', [$this, 'handle_ajax_scan']);
    }

    public function add_menu_pages() {
        add_menu_page(
            'SecureNode WP',
            'SecureNode',
            'manage_options',
            'securenode-dashboard',
            [$this, 'render_dashboard'],
            'dashicons-shield-alt',
            80
        );

        add_submenu_page(
            'securenode-dashboard',
            __('Escáneres', 'securenode-wp'),
            __('Escáneres', 'securenode-wp'),
            'manage_options',
            'securenode-scanners',
            [$this, 'render_scanners']
        );

        add_submenu_page(
            'securenode-dashboard',
            __('Hardening', 'securenode-wp'),
            __('Hardening', 'securenode-wp'),
            'manage_options',
            'securenode-hardening',
            [$this, 'render_hardening']
        );

        add_submenu_page(
            'securenode-dashboard',
            __('Logs', 'securenode-wp'),
            __('Logs', 'securenode-wp'),
            'manage_options',
            'securenode-logs',
            [$this, 'render_logs']
        );

        add_submenu_page(
            'securenode-dashboard',
            __('Configuración API', 'securenode-wp'),
            __('Configuración API', 'securenode-wp'),
            'manage_options',
            'securenode-settings',
            [$this, 'render_settings']
        );
    }

    public function enqueue_assets($hook) {
        if (strpos($hook, 'securenode') === false) {
            return;
        }

        wp_enqueue_style('securenode-admin-css', SECURENODE_URL . 'assets/css/admin-style.css', [], SECURENODE_VERSION);
        wp_enqueue_script('securenode-admin-js', SECURENODE_URL . 'assets/js/admin-script.js', ['jquery'], SECURENODE_VERSION, true);

        wp_localize_script('securenode-admin-js', 'securenode_admin_vars', [
            'nonce' => wp_create_nonce('securenode_admin_ajax')
        ]);
    }

    public function render_dashboard() {
        $this->load_template('dashboard');
    }

    public function render_scanners() {
        $this->load_template('scanners');
    }

    public function render_hardening() {
        $this->load_template('hardening');
    }

    public function render_logs() {
        $this->load_template('logs');
    }

    public function render_settings() {
        $this->load_template('settings');
    }

    public function handle_save_settings() {
        if (!current_user_can('manage_options')) return;

        $module = $_POST['module'] ?? '';
        check_admin_referer('securenode_save_' . $module);

        $settings = $_POST['settings'] ?? [];
        // Sanitización básica (en un sistema real sería más exhaustiva por campo)
        $sanitized_settings = array_map('sanitize_text_field', $settings);

        update_option('securenode_settings_' . $module, $sanitized_settings);

        wp_redirect(add_query_arg('message', '1', wp_get_referer()));
        exit;
    }

    public function handle_rotate_keys() {
        if (!current_user_can('manage_options')) return;
        check_admin_referer('securenode_rotate_keys');

        $auth = new \SecureNode\Api\Auth();
        $auth->rotate_credentials();

        wp_redirect(add_query_arg('message', '2', wp_get_referer()));
        exit;
    }

    public function handle_ajax_scan() {
        check_ajax_referer('securenode_admin_ajax', 'nonce');
        if (!current_user_can('manage_options')) wp_send_json_error();

        $scanner = \SecureNode\Core\Container::get_instance()->get_module('scanner');
        if ($scanner) {
            $results = $scanner->run_full_scan();
            wp_send_json_success($results);
        }
        wp_send_json_error();
    }

    private function load_template($name) {
        $file = SECURENODE_PATH . 'templates/' . $name . '.php';
        if (file_exists($file)) {
            include $file;
        } else {
            echo '<div class="wrap"><h1>' . esc_html__('Vista no encontrada', 'securenode-wp') . '</h1></div>';
        }
    }
}
