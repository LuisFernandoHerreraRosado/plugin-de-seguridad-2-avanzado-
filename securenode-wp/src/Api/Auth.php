<?php

namespace SecureNode\Api;

/**
 * Lógica de Autenticación para la API REST
 * Implementa validación mediante firmas HMAC para comunicación segura con el panel externo.
 */
class Auth {

    /**
     * Valida una petición REST entrante
     *
     * @param \WP_REST_Request $request
     * @return bool|\WP_Error
     */
    public function validate_request($request) {
        $api_key = get_option('securenode_api_key');
        $api_secret = get_option('securenode_api_secret');

        if (!$api_key || !$api_secret) {
            return new \WP_Error('securenode_not_configured', __('Plugin no configurado para acceso externo.', 'securenode-wp'), ['status' => 403]);
        }

        $received_key = $request->get_header('X-SecureNode-Key');
        $received_signature = $request->get_header('X-SecureNode-Signature');
        $timestamp = $request->get_header('X-SecureNode-Timestamp');

        if (!$received_key || !$received_signature || !$timestamp) {
            return new \WP_Error('securenode_missing_headers', __('Cabeceras de autenticación faltantes.', 'securenode-wp'), ['status' => 401]);
        }

        // Protección contra replay attacks (ventana de 5 minutos)
        if (abs(time() - (int)$timestamp) > 300) {
            return new \WP_Error('securenode_expired_request', __('La petición ha expirado.', 'securenode-wp'), ['status' => 401]);
        }

        if ($received_key !== $api_key) {
            return new \WP_Error('securenode_invalid_key', __('API Key inválida.', 'securenode-wp'), ['status' => 401]);
        }

        // Verificar firma HMAC
        $method = $request->get_method();
        $path = $request->get_route();
        $body = $request->get_body();

        $data_to_sign = $method . '|' . $path . '|' . $timestamp . '|' . $body;
        $expected_signature = hash_hmac('sha256', $data_to_sign, $api_secret);

        if (!hash_equals($expected_signature, $received_signature)) {
            return new \WP_Error('securenode_invalid_signature', __('Firma de seguridad inválida.', 'securenode-wp'), ['status' => 401]);
        }

        return true;
    }

    /**
     * Genera nuevas credenciales para el panel externo
     */
    public function rotate_credentials() {
        $api_key = wp_generate_password(32, false);
        $api_secret = wp_generate_password(64, false);

        update_option('securenode_api_key', $api_key);
        update_option('securenode_api_secret', $api_secret);

        return [
            'api_key' => $api_key,
            'api_secret' => $api_secret
        ];
    }
}
