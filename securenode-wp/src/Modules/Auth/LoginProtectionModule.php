<?php

namespace SecureNode\Modules\Auth;

use SecureNode\Common\AbstractModule;

/**
 * Módulo de Protección de Inicio de Sesión
 */
class LoginProtectionModule extends AbstractModule {

    public function get_id() {
        return 'login_protection';
    }

    public function get_name() {
        return __('Protección de Login', 'securenode-wp');
    }

    public function init() {
        add_action('wp_login_failed', [$this, 'track_failed_login']);
        add_action('login_form_login', [$this, 'check_brute_force']);
    }

    public function track_failed_login($username) {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '';
        $transient_key = 'sn_failed_login_' . md5($ip);
        $attempts = (int)get_transient($transient_key) + 1;

        set_transient($transient_key, $attempts, HOUR_IN_SECONDS);

        if ($attempts >= 5) {
            $this->apply_block($ip);
        }
    }

    public function check_brute_force() {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '';
        if (get_transient('sn_blocked_ip_' . md5($ip))) {
            wp_die(__('Demasiados intentos de inicio de sesión. Por favor, inténtalo más tarde.', 'securenode-wp'), __('Acceso Temporalmente Bloqueado', 'securenode-wp'), ['response' => 403]);
        }
    }

    private function apply_block($ip) {
        set_transient('sn_blocked_ip_' . md5($ip), true, 15 * MINUTE_IN_SECONDS);

        do_action('securenode_log_event', [
            'module' => $this->get_id(),
            'severity' => 'critical',
            'message' => sprintf(__('Bloqueo temporal aplicado a la IP por fuerza bruta: %s', 'securenode-wp'), $ip)
        ]);
    }
}
