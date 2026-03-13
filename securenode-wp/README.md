# SecureNode WP

**SecureNode WP** es un plugin de seguridad de grado profesional para WordPress, diseñado con una arquitectura modular y escalable. Su objetivo principal es proporcionar protección avanzada, monitoreo de integridad y una integración fluida con **SecureNode Central**, un panel de administración externo centralizado.

## Arquitectura

El plugin sigue los estándares modernos de desarrollo en WordPress y PHP:

- **Namespace:** `SecureNode\`
- **Estándar de Autoloading:** PSR-4 (simulado vía cargador interno).
- **Patrón de Diseño:** Contenedor de Servicios (Service Container) para gestión de dependencias y módulos.
- **Modularidad:** Cada funcionalidad (Firewall, Scanner, Hardening) es un módulo independiente que puede ser activado o desactivado.
- **API First:** Diseñado para exponer todas sus capacidades a través de una API REST segura.

## Estructura de Carpetas

- `src/Core/`: Núcleo del plugin y gestión del ciclo de vida.
- `src/Modules/`: Funcionalidades específicas del plugin.
- `src/Api/`: Controladores REST y lógica de autenticación externa.
- `src/Admin/`: Interfaz de usuario dentro de WordPress.
- `src/Common/`: Clases base y utilidades compartidas.
- `templates/`: Archivos de vista para el panel de administración.
- `assets/`: Recursos estáticos (CSS, JS, Imágenes).
- `languages/`: Archivos de traducción.

## SecureNode Central

**SecureNode Central** es la plataforma externa que permite gestionar múltiples instancias de WordPress con SecureNode WP instalado, centralizando alertas, reportes y configuraciones.
