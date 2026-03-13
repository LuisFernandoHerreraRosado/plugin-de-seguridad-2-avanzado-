<?php

namespace SecureNode\Modules\Logs;

use SecureNode\Common\AbstractModule;

/**
 * Módulo de Logs y Auditoría
 */
class LoggerModule extends AbstractModule {

    public function get_id() {
        return 'logs';
    }

    public function get_name() {
        return __('Registro y Auditoría', 'securenode-wp');
    }

    public function init() {
        add_action('securenode_log_event', [$this, 'log_event']);

        // Hooks comunes para auditar
        add_action('wp_login', [$this, 'audit_login'], 10, 2);
        add_action('wp_login_failed', [$this, 'audit_login_failed']);
    }

    /**
     * Crea la tabla de logs en la base de datos
     */
    public static function create_table() {
        global $wpdb;
        $table_name = $wpdb->prefix . 'sn_logs';
        $charset_collate = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE $table_name (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            time datetime DEFAULT '0000-00-00 00:00:00' NOT NULL,
            module varchar(50) NOT NULL,
            severity varchar(20) NOT NULL,
            message text NOT NULL,
            user_id bigint(20),
            ip_address varchar(45),
            context text,
            PRIMARY KEY  (id),
            KEY time (time),
            KEY severity (severity)
        ) $charset_collate;";

        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);
    }

    /**
     * Registra un evento en la base de datos
     */
    public function log_event($data) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'sn_logs';

        $defaults = [
            'time' => current_time('mysql'),
            'module' => 'general',
            'severity' => 'info',
            'message' => '',
            'user_id' => get_current_user_id(),
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? '',
            'context' => '',
        ];

        $entry = wp_parse_args($data, $defaults);

        $wpdb->insert($table_name, $entry);
    }

    public function audit_login($user_login, $user) {
        $this->log_event([
            'module' => 'auth',
            'severity' => 'info',
            'message' => sprintf(__('Inicio de sesión exitoso: %s', 'securenode-wp'), $user_login),
            'user_id' => $user->ID
        ]);
    }

    public function audit_login_failed($username) {
        $this->log_event([
            'module' => 'auth',
            'severity' => 'warning',
            'message' => sprintf(__('Intento de inicio de sesión fallido: %s', 'securenode-wp'), $username)
        ]);
    }
}
