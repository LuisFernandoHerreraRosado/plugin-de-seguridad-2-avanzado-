<?php
/**
 * Plugin Name: SecureNode WP
 * Plugin URI: https://securenode.io
 * Description: Suite de seguridad profesional modular y escalable para WordPress con integración a SecureNode Central.
 * Version: 1.0.0
 * Author: SecureNode Team
 * Author URI: https://securenode.io
 * License: GPL2
 * Text Domain: securenode-wp
 * Domain Path: /languages
 */

if (!defined('ABSPATH')) {
    exit;
}

// Definición de constantes
define('SECURENODE_VERSION', '1.0.0');
define('SECURENODE_PATH', plugin_dir_path(__FILE__));
define('SECURENODE_URL', plugin_dir_url(__FILE__));

/**
 * Autoloader básico para PSR-4 bajo el namespace SecureNode
 */
spl_autoload_register(function ($class) {
    $prefix = 'SecureNode\\';
    $base_dir = SECURENODE_PATH . 'src/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

/**
 * Función principal para inicializar el plugin
 */
function run_securenode_wp() {
    $container = \SecureNode\Core\Container::get_instance();
    $container->init();
}

// Iniciar el plugin
add_action('plugins_loaded', 'run_securenode_wp');

/**
 * Ganchos de activación y desactivación
 */
register_activation_hook(__FILE__, function() {
    // Lógica de activación (migraciones, creación de tablas, etc.)
    \SecureNode\Core\Container::get_instance()->activate();
});

register_deactivation_hook(__FILE__, function() {
    // Lógica de desactivación (limpieza de cron, etc.)
    \SecureNode\Core\Container::get_instance()->deactivate();
});
