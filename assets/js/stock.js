$(document).ready(function () {
    $('#btnBuscarStock').click(function () {
        const referencia = $('#referenciaProducto').val().trim();

        if (!referencia) {
            alert("Ingrese la referencia del producto.");
            return;
        }

        $.ajax({
            url: 'stock.php',
            type: 'POST',
            data: { 
                accion: 'buscar', 
                referenciaProducto: referencia // correcto
            },
            dataType: 'json',
            success: function (response) {
                if (response.success) {
                    $('#descripcionProducto').val(response.data.descripcion);
                    $('#stockActual').val(response.data.stock);
                    $('#btnActualizarStock').prop('disabled', false);
                } else {
                    alert(response.mensaje || "Producto no encontrado.");
                    limpiarFormulario();
                }
            },
            error: function () {
                alert("Error al buscar el producto.");
            }
        });
    });

    $('#btnActualizarStock').click(function () {
        const referencia = $('#referenciaProducto').val().trim();
        const stock = parseInt($('#nuevoStock').val());

        if (!referencia || isNaN(stock)) {
            alert("Referencia y nuevo stock son obligatorios.");
            return;
        }

        $.ajax({
            url: 'stock.php',
            type: 'POST',
            data: {
                accion: 'actualizarStock',
                referenciaProducto: referencia, // también asegúrate que este sea el nombre esperado en PHP
                nuevoStock: stock // que coincida con $_POST['nuevoStock']
            },
            dataType: 'json',
            success: function (response) {
                if (response.success) {
                    alert("Stock actualizado con éxito.");
                    cargarStock();
                    limpiarFormulario();
                } else {
                    alert(response.mensaje || "No se pudo actualizar el stock.");
                }
            },
            error: function () {
                alert("Error al actualizar el stock.");
            }
        });
    });

    $('#btnLimpiarStock').click(function () {
        limpiarFormulario();
    });

    function limpiarFormulario() {
        $('#referenciaProducto').val('');
        $('#descripcionProducto').val('');
        $('#stockActual').val('');
        $('#nuevoStock').val('');
        $('#btnActualizarStock').prop('disabled', true);
    }

    function cargarStock() {
        $.ajax({
            url: 'stock.php?ajax=1',
            method: 'GET',
            dataType: 'json',
            success: function (data) {
                const tbody = $('#stockTable tbody');
                tbody.empty();

                if (data.length === 0) {
                    tbody.append('<tr><td colspan="5" class="text-center">No hay productos registrados.</td></tr>');
                    return;
                }

                data.forEach(prod => {
                    const row = `
                        <tr>
                            <td>${prod.referencia}</td>
                            <td>${prod.descripcion}</td>
                            <td>${prod.categoria}</td>
                            <td>${parseFloat(prod.precio).toLocaleString('es-CO', { style: 'currency', currency: 'COP' })}</td>
                            <td>${prod.stock}</td>
                        </tr>`;
                    tbody.append(row);
                });
            },
            error: function () {
                alert("Error al cargar la tabla de stock.");
            }
        });
    }

    cargarStock();
}); // 👈 CIERRE del document.ready
