<div class="wrap">
    <h1><?php _e('Escáner de Seguridad', 'securenode-wp'); ?></h1>

    <div class="sn-scanner-actions" style="margin-bottom: 20px;">
        <button id="sn-run-scan" class="button button-primary button-large"><?php _e('Escanear mi sitio web ahora', 'securenode-wp'); ?></button>
    </div>

    <div id="sn-scan-results">
        <?php
        $last_results = get_option('securenode_last_scan_results');
        if ($last_results) : ?>
            <div class="card">
                <h3><?php _e('Resultados del último escaneo', 'securenode-wp'); ?></h3>
                <p><strong><?php _e('Fecha:', 'securenode-wp'); ?></strong> <?php echo esc_html($last_results['timestamp']); ?></p>
                <!-- Detalles de resultados -->
                <pre><?php print_r($last_results); ?></pre>
            </div>
        <?php else : ?>
            <p><?php _e('Aún no se ha realizado ningún escaneo.', 'securenode-wp'); ?></p>
        <?php endif; ?>
    </div>
</div>
