<div class="wrap">
    <h1><?php _e('Configuración de Hardening', 'securenode-wp'); ?></h1>
    <form method="post" action="<?php echo admin_url('admin-post.php'); ?>">
        <input type="hidden" name="action" value="securenode_save_settings">
        <input type="hidden" name="module" value="hardening">
        <?php wp_nonce_field('securenode_save_hardening'); ?>

        <table class="form-table">
            <?php
            $options = get_option('securenode_settings_hardening', []);
            $fields = [
                'disable_file_editor' => __('Desactivar Editor de Archivos', 'securenode-wp'),
                'disable_xmlrpc' => __('Desactivar XML-RPC', 'securenode-wp'),
                'hide_wp_version' => __('Ocultar Versión de WordPress', 'securenode-wp'),
                'disable_rest_api_anonymous' => __('Restringir API REST a Usuarios Autenticados', 'securenode-wp'),
            ];
            foreach ($fields as $id => $label) : ?>
            <tr>
                <th scope="row"><?php echo esc_html($label); ?></th>
                <td>
                    <input type="checkbox" name="settings[<?php echo esc_attr($id); ?>]" value="1" <?php checked(1, $options[$id] ?? 0); ?>>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php submit_button(); ?>
    </form>
</div>
