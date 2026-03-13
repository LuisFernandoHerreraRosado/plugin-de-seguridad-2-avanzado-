<?php
/**
 * Archivo de desinstalación de SecureNode WP
 * Limpia todas las opciones y tablas creadas por el plugin.
 */

if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

// Eliminar opciones
$options_to_delete = [
    'securenode_version',
    'securenode_active_modules',
    'securenode_api_key',
    'securenode_api_secret',
    'securenode_last_scan_results',
];

foreach ($options_to_delete as $option) {
    delete_option($option);
}

// Eliminar opciones de módulos
global $wpdb;
$wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE 'securenode_settings_%'");

// Eliminar tabla de logs
$table_name = $wpdb->prefix . 'sn_logs';
$wpdb->query("DROP TABLE IF EXISTS $table_name");
