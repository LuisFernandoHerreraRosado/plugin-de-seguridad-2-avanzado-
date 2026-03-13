<div class="wrap">
    <h1><?php _e('Registros de Seguridad (Logs)', 'securenode-wp'); ?></h1>
    <table class="wp-list-table widefat fixed striped">
        <thead>
            <tr>
                <th><?php _e('Fecha', 'securenode-wp'); ?></th>
                <th><?php _e('Módulo', 'securenode-wp'); ?></th>
                <th><?php _e('Severidad', 'securenode-wp'); ?></th>
                <th><?php _e('Mensaje', 'securenode-wp'); ?></th>
                <th><?php _e('IP', 'securenode-wp'); ?></th>
            </tr>
        </thead>
        <tbody>
            <?php
            global $wpdb;
            $logs = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}sn_logs ORDER BY time DESC LIMIT 50");
            if ($logs) :
                foreach ($logs as $log) : ?>
                <tr>
                    <td><?php echo esc_html($log->time); ?></td>
                    <td><?php echo esc_html($log->module); ?></td>
                    <td><span class="sn-badge sn-badge-<?php echo esc_attr($log->severity); ?>"><?php echo esc_html($log->severity); ?></span></td>
                    <td><?php echo esc_html($log->message); ?></td>
                    <td><?php echo esc_html($log->ip_address); ?></td>
                </tr>
                <?php endforeach;
            else : ?>
                <tr><td colspan="5"><?php _e('No hay registros disponibles.', 'securenode-wp'); ?></td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
