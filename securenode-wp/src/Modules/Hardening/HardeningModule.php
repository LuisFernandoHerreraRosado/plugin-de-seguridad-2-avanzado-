<?php

namespace SecureNode\Modules\Hardening;

use SecureNode\Common\AbstractModule;

/**
 * Módulo de Fortalecimiento (Hardening)
 */
class HardeningModule extends AbstractModule {

    public function get_id() {
        return 'hardening';
    }

    public function get_name() {
        return __('Fortalecimiento (Hardening)', 'securenode-wp');
    }

    public function init() {
        $options = $this->get_options();

        if (!empty($options['disable_file_editor'])) {
            if (!defined('DISALLOW_FILE_EDIT')) {
                define('DISALLOW_FILE_EDIT', true);
            }
        }

        if (!empty($options['disable_xmlrpc'])) {
            add_filter('xmlrpc_enabled', '__return_false');
            add_filter('xmlrpc_methods', function($methods) {
                unset($methods['pingback.ping']);
                return $methods;
            });
        }

        if (!empty($options['hide_wp_version'])) {
            add_filter('the_generator', '__return_empty_string');
        }

        if (!empty($options['disable_rest_api_anonymous'])) {
            add_filter('rest_authentication_errors', function($result) {
                if (!empty($result)) {
                    return $result;
                }
                if (!is_user_logged_in()) {
                    return new \WP_Error('rest_not_logged_in', __('API REST restringida a usuarios autenticados.', 'securenode-wp'), array('status' => 401));
                }
                return $result;
            });
        }
    }

    public function activate() {
        // Valores por defecto
        $default_options = [
            'disable_file_editor' => true,
            'disable_xmlrpc' => true,
            'hide_wp_version' => true,
            'disable_rest_api_anonymous' => false,
        ];

        if (false === get_option('securenode_settings_hardening')) {
            $this->update_options($default_options);
        }
    }
}
