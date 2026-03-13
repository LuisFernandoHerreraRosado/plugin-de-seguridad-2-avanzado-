<?php

namespace SecureNode\Modules\Firewall;

use SecureNode\Common\AbstractModule;

/**
 * Módulo de Firewall y Control de Acceso
 */
class FirewallModule extends AbstractModule {

    public function get_id() {
        return 'firewall';
    }

    public function get_name() {
        return __('Firewall de Aplicación (WAF)', 'securenode-wp');
    }

    public function init() {
        add_action('init', [$this, 'inspect_request'], 1);
    }

    /**
     * Inspecciona cada petición entrante
     */
    public function inspect_request() {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '';

        if ($this->is_ip_blocked($ip)) {
            wp_die(__('Tu dirección IP ha sido bloqueada por motivos de seguridad.', 'securenode-wp'), __('Acceso Denegado', 'securenode-wp'), ['response' => 403]);
        }

        if ($this->is_bad_user_agent()) {
            wp_die(__('Acceso denegado: User-Agent no permitido.', 'securenode-wp'), __('Acceso Denegado', 'securenode-wp'), ['response' => 403]);
        }
    }

    private function is_ip_blocked($ip) {
        $blocked_ips = get_option('securenode_blocked_ips', []);
        return in_array($ip, $blocked_ips);
    }

    private function is_bad_user_agent() {
        $ua = $_SERVER['HTTP_USER_AGENT'] ?? '';
        $bad_agents = ['sqlmap', 'nikto', 'dirbuster', 'censys']; // Simplificado

        foreach ($bad_agents as $agent) {
            if (stripos($ua, $agent) !== false) {
                return true;
            }
        }
        return false;
    }

    public function block_ip($ip) {
        $blocked_ips = get_option('securenode_blocked_ips', []);
        if (!in_array($ip, $blocked_ips)) {
            $blocked_ips[] = $ip;
            update_option('securenode_blocked_ips', $blocked_ips);

            do_action('securenode_log_event', [
                'module' => $this->get_id(),
                'severity' => 'warning',
                'message' => sprintf(__('IP bloqueada automáticamente: %s', 'securenode-wp'), $ip)
            ]);
        }
    }
}
