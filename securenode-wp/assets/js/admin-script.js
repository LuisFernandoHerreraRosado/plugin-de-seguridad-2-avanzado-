jQuery(document).ready(function($) {
    // Manejo de escaneo mediante AJAX
    $('#sn-run-scan').on('click', function(e) {
        e.preventDefault();
        const $btn = $(this);
        $btn.prop('disabled', true).text('Escaneando...');

        $.post(ajaxurl, {
            action: 'securenode_run_scan',
            nonce: securenode_admin_vars.nonce
        }, function(response) {
            $btn.prop('disabled', false).text('Escanear mi sitio web ahora');
            if (response.success) {
                alert('Escaneo completado con éxito.');
                location.reload();
            } else {
                alert('Error al realizar el escaneo.');
            }
        });
    });
});
