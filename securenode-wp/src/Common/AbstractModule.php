<?php

namespace SecureNode\Common;

/**
 * Clase Base para Módulos
 */
abstract class AbstractModule {

    /**
     * ID único del módulo
     */
    abstract public function get_id();

    /**
     * Nombre amigable del módulo
     */
    abstract public function get_name();

    /**
     * Inicialización del módulo (hooks de WP)
     */
    abstract public function init();

    /**
     * Lógica de activación específica del módulo
     */
    public function activate() {}

    /**
     * Lógica de desactivación específica del módulo
     */
    public function deactivate() {}

    /**
     * Obtener opciones del módulo
     */
    protected function get_options() {
        return get_option('securenode_settings_' . $this->get_id(), []);
    }

    /**
     * Guardar opciones del módulo
     */
    protected function update_options($options) {
        update_option('securenode_settings_' . $this->get_id(), $options);
    }

    /**
     * Verifica si el módulo está activo según la configuración global
     */
    public function is_enabled() {
        $global_settings = get_option('securenode_active_modules', []);
        return isset($global_settings[$this->get_id()]) && $global_settings[$this->get_id()] === true;
    }
}
