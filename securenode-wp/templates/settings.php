<div class="wrap">
    <h1><?php _e('Configuración de API y Conexión Externa', 'securenode-wp'); ?></h1>
    <div class="card">
        <h3><?php _e('Credenciales de SecureNode Central', 'securenode-wp'); ?></h3>
        <p><?php _e('Usa estas credenciales para conectar este sitio con tu panel externo SecureNode Central.', 'securenode-wp'); ?></p>

        <table class="form-table">
            <tr>
                <th scope="row"><?php _e('API Key', 'securenode-wp'); ?></th>
                <td><code><?php echo esc_html(get_option('securenode_api_key') ?: __('No generada', 'securenode-wp')); ?></code></td>
            </tr>
            <tr>
                <th scope="row"><?php _e('API Secret', 'securenode-wp'); ?></th>
                <td><code><?php echo esc_html(get_option('securenode_api_secret') ?: __('No generada', 'securenode-wp')); ?></code></td>
            </tr>
        </table>

        <form method="post" action="<?php echo admin_url('admin-post.php'); ?>">
            <input type="hidden" name="action" value="securenode_rotate_api_keys">
            <?php wp_nonce_field('securenode_rotate_keys'); ?>
            <?php submit_button(__('Generar nuevas credenciales', 'securenode-wp'), 'secondary'); ?>
        </form>
    </div>
</div>
