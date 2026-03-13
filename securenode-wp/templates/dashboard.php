<div class="wrap securenode-dashboard">
    <h1><?php echo esc_html__('SecureNode WP - Panel de Control', 'securenode-wp'); ?></h1>

    <div class="securenode-status-cards">
        <div class="sn-card sn-status-ok">
            <h3><?php _e('Salud del Sitio', 'securenode-wp'); ?></h3>
            <div class="sn-score">85/100</div>
            <p><?php _e('Tu sitio está mayormente protegido.', 'securenode-wp'); ?></p>
        </div>

        <div class="sn-card">
            <h3><?php _e('Último Escaneo', 'securenode-wp'); ?></h3>
            <p><strong><?php _e('Fecha:', 'securenode-wp'); ?></strong> <?php echo esc_html(get_option('securenode_last_scan_results')['timestamp'] ?? 'N/A'); ?></p>
            <p><strong><?php _e('Resultado:', 'securenode-wp'); ?></strong> <?php _e('Limpio', 'securenode-wp'); ?></p>
            <a href="<?php echo admin_url('admin.php?page=securenode-scanners'); ?>" class="button button-primary"><?php _e('Ver detalles', 'securenode-wp'); ?></a>
        </div>

        <div class="sn-card">
            <h3><?php _e('Conexión Central', 'securenode-wp'); ?></h3>
            <?php if (get_option('securenode_api_key')) : ?>
                <p><span class="sn-badge sn-badge-success"><?php _e('Conectado', 'securenode-wp'); ?></span></p>
                <p><?php _e('Sincronizando con SecureNode Central.', 'securenode-wp'); ?></p>
            <?php else : ?>
                <p><span class="sn-badge sn-badge-warning"><?php _e('No configurado', 'securenode-wp'); ?></span></p>
                <a href="<?php echo admin_url('admin.php?page=securenode-settings'); ?>" class="button"><?php _e('Configurar ahora', 'securenode-wp'); ?></a>
            <?php endif; ?>
        </div>
    </div>

    <div class="securenode-main-grid">
        <div class="sn-section">
            <h2><?php _e('Alertas Recientes', 'securenode-wp'); ?></h2>
            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th><?php _e('Fecha', 'securenode-wp'); ?></th>
                        <th><?php _e('Severidad', 'securenode-wp'); ?></th>
                        <th><?php _e('Mensaje', 'securenode-wp'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="3"><?php _e('No hay alertas críticas en este momento.', 'securenode-wp'); ?></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="sn-section">
            <h2><?php _e('Acciones Rápidas', 'securenode-wp'); ?></h2>
            <div class="sn-quick-actions">
                <button class="button button-large"><?php _e('Lanzar Escaneo Completo', 'securenode-wp'); ?></button>
                <button class="button button-large"><?php _e('Limpiar Cache de Seguridad', 'securenode-wp'); ?></button>
                <button class="button button-large"><?php _e('Generar Reporte PDF', 'securenode-wp'); ?></button>
            </div>
        </div>
    </div>
</div>

<style>
.securenode-status-cards {
    display: flex;
    gap: 20px;
    margin-top: 20px;
}
.sn-card {
    background: #fff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    flex: 1;
}
.sn-score {
    font-size: 32px;
    font-weight: bold;
    color: #46b450;
}
.sn-badge {
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: bold;
}
.sn-badge-success { background: #e7f6e7; color: #46b450; }
.sn-badge-warning { background: #fcf9e8; color: #856404; }
.securenode-main-grid {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 20px;
    margin-top: 30px;
}
.sn-section {
    background: #fff;
    padding: 20px;
    border-radius: 8px;
}
.sn-quick-actions {
    display: flex;
    flex-direction: column;
    gap: 10px;
}
</style>
