<?php

namespace SecureNode\Modules\Backups;

use SecureNode\Common\AbstractModule;

/**
 * Módulo de Copias de Seguridad
 */
class BackupModule extends AbstractModule {

    public function get_id() {
        return 'backups';
    }

    public function get_name() {
        return __('Copias de Seguridad (Backups)', 'securenode-wp');
    }

    public function init() {
        add_action('securenode_scheduled_backup', [$this, 'create_db_backup']);
    }

    /**
     * Crea un volcado de la base de datos
     */
    public function create_db_backup() {
        global $wpdb;

        // Simulación de generación de SQL para propósitos de la arquitectura
        $tables = $wpdb->get_results("SHOW TABLES", ARRAY_N);
        $sql_content = "-- SecureNode WP Backup\n-- Date: " . current_time('mysql') . "\n\n";

        foreach ($tables as $table) {
            $table_name = $table[0];
            $sql_content .= "DROP TABLE IF EXISTS `$table_name`;\n";
            $row = $wpdb->get_row("SHOW CREATE TABLE `$table_name`", ARRAY_N);
            $sql_content .= $row[1] . ";\n\n";
        }

        $upload_dir = wp_upload_dir();
        $backup_path = $upload_dir['basedir'] . '/securenode-backups/';
        if (!file_exists($backup_path)) {
            wp_mkdir_p($backup_path);
            // Proteger directorio
            file_put_contents($backup_path . 'index.php', '<?php // Silence');
            file_put_contents($backup_path . '.htaccess', 'deny from all');
        }

        $filename = 'backup-' . date('Y-m-d-H-i-s') . '.sql';
        file_put_contents($backup_path . $filename, $sql_content);

        do_action('securenode_log_event', [
            'module' => $this->get_id(),
            'severity' => 'info',
            'message' => sprintf(__('Copia de seguridad de la base de datos creada: %s', 'securenode-wp'), $filename)
        ]);

        return $filename;
    }

    public function activate() {
        if (!wp_next_scheduled('securenode_scheduled_backup')) {
            wp_schedule_event(time(), 'weekly', 'securenode_scheduled_backup');
        }
    }

    public function deactivate() {
        wp_clear_scheduled_hook('securenode_scheduled_backup');
    }
}
