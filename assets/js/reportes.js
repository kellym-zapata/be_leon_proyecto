$(document).ready(function() {
    // Al hacer clic en el botón 'Generar Reporte'
    $('#btnGenerar').on('click', function() {
        const tipoReporte = $('#tipoReporte').val();

        if (tipoReporte === '') {
            alert('Por favor, selecciona un tipo de reporte.');
            return;
        }

        $.ajax({
            url: 'reportes.php',
            method: 'POST',
            data: {
                accion: 'consultar',
                tipo: tipoReporte
            },
            dataType: 'json',
            success: function(data) {
                if (data.length > 0) {
                    mostrarTabla(data);
                    $('#btnExportar').prop('disabled', false);
                } else {
                    $('#tablaReporte thead').html('');
                    $('#tablaReporte tbody').html('<tr><td colspan="100%">No se encontraron datos para este reporte.</td></tr>');
                    $('#btnExportar').prop('disabled', true);
                }
            },
            error: function(xhr, status, error) {
                console.error('Error al obtener los datos:', error);
                alert('Ocurrió un error al generar el reporte.');
            }
        });
    });

    // Al hacer clic en el botón 'Exportar a Excel'
    $('#btnExportar').on('click', function() {
        const tipoReporte = $('#tipoReporte').val();
        if (tipoReporte === '') {
            alert('Por favor, selecciona un tipo de reporte.');
            return;
        }

        // Crear un formulario temporal para la descarga
        const form = $('<form>', {
            'action': 'reportes.php',
            'method': 'post',
            'target': '_blank',
            'style': 'display: none;'
        }).appendTo('body');

        $('<input>').attr({
            type: 'hidden',
            name: 'accion',
            value: 'exportar'
        }).appendTo(form);

        $('<input>').attr({
            type: 'hidden',
            name: 'tipo',
            value: tipoReporte
        }).appendTo(form);

        form.submit().remove();
    });

    function mostrarTabla(datos) {
        const tabla = $('#tablaReporte');
        const thead = tabla.find('thead');
        const tbody = tabla.find('tbody');
        thead.html('');
        tbody.html('');

        // Crear encabezados
        if (datos.length > 0) {
            const headers = Object.keys(datos[0]);
            let headerRow = '<tr>';
            headers.forEach(header => {
                headerRow += `<th>${header}</th>`;
            });
            headerRow += '</tr>';
            thead.append(headerRow);

            // Llenar cuerpo de la tabla
            datos.forEach(fila => {
                let bodyRow = '<tr>';
                headers.forEach(header => {
                    bodyRow += `<td>${fila[header]}</td>`;
                });
                bodyRow += '</tr>';
                tbody.append(bodyRow);
            });
        }
    }
});