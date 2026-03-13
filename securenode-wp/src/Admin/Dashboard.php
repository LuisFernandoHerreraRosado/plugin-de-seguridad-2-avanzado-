<?php

namespace SecureNode\Admin;

/**
 * Gestión del Panel de Administración en WordPress
 */
class Dashboard {

    public function register() {
        add_action('admin_menu', [$this, 'add_menu_pages']);
        add_action('admin_enqueue_scripts', [$this, 'enqueue_assets']);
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

    private function load_template($name) {
        $file = SECURENODE_PATH . 'templates/' . $name . '.php';
        if (file_exists($file)) {
            include $file;
        } else {
            echo '<div class="wrap"><h1>' . esc_html__('Vista no encontrada', 'securenode-wp') . '</h1></div>';
        }
    }
}
