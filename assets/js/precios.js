$(document).ready(function () {
    // Buscar producto
    $('#btnBuscar').click(function (e) {
        e.preventDefault();
        const referencia = $('#referencia').val().trim();

        if (!referencia) {
            alert("Ingrese la referencia del producto.");
            return;
        }

        $.ajax({
            url: 'precios.php',
            type: 'POST',
            data: { accion: 'buscar', referencia },
            dataType: 'json',
            success: function (response) {
                if (response.success) {
                    $('#descripcion').val(response.data.descripcion);
                    $('#precio').val(response.data.precio);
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

    // Actualizar precio
    $('#btnActualizarPrecio').click(function (e) {
        e.preventDefault();
        const referencia = $('#referencia').val().trim();
        let precioStr = $('#precio').val().replace(/\./g, '').replace(',', '.');
        const precio = parseFloat(precioStr);

        if (!referencia || isNaN(precio)) {
            alert("Referencia y nuevo precio son obligatorios y válidos.");
            return;
        }

        $.ajax({
            url: 'precios.php',
            type: 'POST',
            data: {
                accion: 'actualizarPrecio',
                referencia,
                precio
            },
            dataType: 'json',
            success: function (response) {
                if (response.success) {
                    alert("Precio actualizado con éxito.");
                    cargarProductos(); // refrescar tabla
                } else {
                   // alert(response.mensaje || "No se pudo actualizar el precio.");
                }
            },
            error: function () {
                alert("Error al actualizar el precio.");
            }
        });
    });

    // Limpiar formulario
    $('#btnLimpiar').click(function () {
        limpiarFormulario();
    });

    function limpiarFormulario() {
        $('#referencia').val('');
        $('#descripcion').val('');
        $('#precio').val('');
    }

    // Cargar todos los productos al iniciar
    function cargarProductos() {
        $.ajax({
            url: 'precios.php?ajax=1',
            method: 'GET',
            dataType: 'json',
            success: function (data) {
                const tbody = $('#productPriceTable tbody');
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
                alert("Error al cargar la tabla de productos.");
            }
        });
    }

    // Inicializa tabla al cargar la página
    cargarProductos();
});
