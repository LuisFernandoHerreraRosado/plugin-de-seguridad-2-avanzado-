<?php

namespace SecureNode\Core;

/**
 * Contenedor de Servicios (Singleton)
 * Orquestador principal del plugin SecureNode WP.
 */
class Container {
    private static $instance = null;
    private $modules = [];
    private $services = [];

    public static function get_instance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        // Inicialización de servicios core si es necesario
    }

    /**
     * Inicializa el plugin cargando los servicios y módulos
     */
    public function init() {
        $this->load_services();
        $this->load_modules();

        // Ejecutar hook para otros plugins o módulos pro
        do_action('securenode_init', $this);
    }

    /**
     * Carga de servicios de infraestructura
     */
    private function load_services() {
        $this->services['rest_api'] = new \SecureNode\Api\RestController();
        $this->services['admin'] = new \SecureNode\Admin\Dashboard();

        foreach ($this->services as $service) {
            if (method_exists($service, 'register')) {
                $service->register();
            }
        }
    }

    /**
     * Carga de módulos funcionales
     */
    private function load_modules() {
        $modules_to_load = [
            'hardening'        => \SecureNode\Modules\Hardening\HardeningModule::class,
            'scanner'          => \SecureNode\Modules\Scanner\ScannerModule::class,
            'logs'             => \SecureNode\Modules\Logs\LoggerModule::class,
            'firewall'         => \SecureNode\Modules\Firewall\FirewallModule::class,
            'login_protection' => \SecureNode\Modules\Auth\LoginProtectionModule::class,
            'backups'          => \SecureNode\Modules\Backups\BackupModule::class,
        ];

        foreach ($modules_to_load as $id => $class) {
            if (class_exists($class)) {
                $module = new $class();
                $this->modules[$id] = $module;
                $module->init();
            }
        }
    }

    /**
     * Obtiene un módulo por su ID
     */
    public function get_module($id) {
        return isset($this->modules[$id]) ? $this->modules[$id] : null;
    }

    /**
     * Lógica de activación
     */
    public function activate() {
        // Crear tablas de BD si es necesario
        \SecureNode\Modules\Logs\LoggerModule::create_table();

        // Disparar activación en módulos
        foreach ($this->modules as $module) {
            $module->activate();
        }

        flush_rewrite_rules();
    }

    /**
     * Lógica de desactivación
     */
    public function deactivate() {
        foreach ($this->modules as $module) {
            $module->deactivate();
        }

        wp_clear_scheduled_hook('securenode_cron_jobs');
    }
}
