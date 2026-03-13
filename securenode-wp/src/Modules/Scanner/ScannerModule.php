<?php

namespace SecureNode\Modules\Scanner;

use SecureNode\Common\AbstractModule;

/**
 * Módulo de Escaneo de Seguridad Avanzado
 */
class ScannerModule extends AbstractModule {

    public function get_id() {
        return 'scanner';
    }

    public function get_name() {
        return __('Escáner de Malware e Integridad', 'securenode-wp');
    }

    public function init() {
        add_action('securenode_scheduled_scan', [$this, 'run_full_scan']);
    }

    public function run_full_scan() {
        $findings = $this->scan_directory(ABSPATH);

        $results = [
            'timestamp' => current_time('mysql'),
            'files_scanned' => count($findings['scanned']),
            'threats_found' => count($findings['threats']),
            'details' => $findings['threats']
        ];

        update_option('securenode_last_scan_results', $results);

        do_action('securenode_log_event', [
            'module' => $this->get_id(),
            'severity' => count($findings['threats']) > 0 ? 'critical' : 'info',
            'message' => sprintf(__('Escaneo completado. Archivos analizados: %d. Amenazas encontradas: %d', 'securenode-wp'), count($findings['scanned']), count($findings['threats']))
        ]);

        return $results;
    }

    private function scan_directory($dir) {
        $threats = [];
        $scanned = [];

        $it = new \RecursiveDirectoryIterator($dir, \RecursiveDirectoryIterator::SKIP_DOTS);
        $files = new \RecursiveIteratorIterator($it, \RecursiveIteratorIterator::SELF_FIRST);

        foreach ($files as $file) {
            if ($file->isFile() && $file->getExtension() === 'php') {
                $scanned[] = $file->getPathname();
                $content = file_get_contents($file->getPathname());

                // Patrones sospechosos
                $patterns = [
                    'eval\s*\(' => 'Uso de eval()',
                    'base64_decode\s*\(' => 'Uso de base64_decode()',
                    'shell_exec\s*\(' => 'Uso de shell_exec()',
                    'gzinflate\s*\(base64_decode' => 'Código ofuscado sospechoso',
                    'GLOBALS\[\'\\x' => 'Posible backdoor ofuscado'
                ];

                foreach ($patterns as $pattern => $description) {
                    if (preg_match('/' . $pattern . '/i', $content)) {
                        $threats[] = [
                            'file' => str_replace(ABSPATH, '', $file->getPathname()),
                            'issue' => $description,
                            'severity' => 'high'
                        ];
                    }
                }
            }

            // Límite para evitar timeouts en el entorno de demo
            if (count($scanned) > 500) break;
        }

        return ['scanned' => $scanned, 'threats' => $threats];
    }

    public function activate() {
        if (!wp_next_scheduled('securenode_scheduled_scan')) {
            wp_schedule_event(time(), 'daily', 'securenode_scheduled_scan');
        }
    }

    public function deactivate() {
        wp_clear_scheduled_hook('securenode_scheduled_scan');
    }
}
