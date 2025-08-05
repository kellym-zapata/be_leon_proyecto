$(document).ready(function () {
  let accion = null;

  $('#formProducto button[type=submit]').on('click', function () {
    accion = $(this).data('accion') || $(this).val();
  });

  $('#formProducto').on('submit', function (e) {
    e.preventDefault();

    const referencia = $('[name=referencia]').val().trim();

    if (!referencia && !['limpiar', 'cancelar'].includes(accion)) {
      alert('La referencia es obligatoria.');
      return;
    }

    if (accion === 'guardar') {
      const descripcion = $('[name=descripcion]').val().trim();
      const categoria = $('[name=categoria_id]').val();
      const clase = $('[name=clase_id]').val();
      const precio = $('[name=precio]').val();
      const stock = $('[name=stock]').val();

      if (!descripcion || !categoria || !clase || !precio || !stock) {
        alert('Todos los campos son obligatorios para guardar.');
        return;
      }

      if (isNaN(precio) || isNaN(stock)) {
        alert('Precio y stock deben ser numéricos.');
        return;
      }
    }

    if (accion === 'limpiar') {
      $('#formProducto')[0].reset();
      cargarProductos(); // <-- también recargamos la tabla completa
      return;
    }

    const btn = $(`#formProducto button[data-accion="${accion}"]`);
    btn.prop('disabled', true).text('Procesando...');

    const formData = {
      accion,
      referencia,
      descripcion: $('[name=descripcion]').val().trim(),
      categoria_id: $('[name=categoria_id]').val(),
      clase_id: $('[name=clase_id]').val(),
      precio: $('[name=precio]').val(),
      stock: $('[name=stock]').val(),
      activo: $('[name=activo]').val() ?? '1'
    };

    $.ajax({
      url: '../controllers/ProductoController.php',
      type: 'POST',
      contentType: 'application/json',
      data: JSON.stringify(formData),
      dataType: 'json',
      success: function (respuesta) {
        btn.prop('disabled', false).text(accion.charAt(0).toUpperCase() + accion.slice(1));

        if (respuesta.success) {
          alert(respuesta.mensaje || 'Acción exitosa');

          if (accion === 'buscar') {
            const prod = respuesta.data;

            if (prod) {
              // Llenar campos del formulario
              $('[name=referencia]').val(prod.referencia ?? '');
              $('[name=descripcion]').val(prod.descripcion ?? '');
              $('[name=categoria_id]').val(prod.categoria_id ?? '');
              $('[name=clase_id]').val(prod.clase_id ?? '');
              $('[name=precio]').val(prod.precio ?? '');
              $('[name=stock]').val(prod.stock ?? '');
              $('[name=activo]').val(prod.activo ?? '1');

              // Mostrar solo ese producto en la tabla
              const tbody = $('#tablaProductos tbody');
              tbody.empty();
              const fila = `
                <tr>
                  <td>${prod.referencia}</td>
                  <td>${prod.descripcion}</td>
                  <td>${prod.categoria}</td>
                  <td>${prod.clase}</td>
                  <td>${parseFloat(prod.precio).toFixed(2)}</td>
                  <td>${parseInt(prod.stock)}</td>
                  <td>${prod.activo == 1 ? 'Sí' : 'No'}</td>
                  <td>${prod.fecha_creacion ?? '-'}</td>
                </tr>`;
              tbody.append(fila);
            } else {
              $('#tablaProductos tbody').html(
                '<tr><td colspan="8" class="text-center text-muted">Producto no encontrado</td></tr>'
              );
            }
          } else {
            $('#formProducto')[0].reset();
            cargarProductos(); // <-- Solo si no es buscar
          }
        } else {
          alert(respuesta.mensaje || 'Error en la acción');
        }
      },
      error: function (xhr, status, error) {
        btn.prop('disabled', false).text(accion.charAt(0).toUpperCase() + accion.slice(1));
        console.error('Error en la solicitud:', status, error);
        alert('Hubo un problema en el envío. Revisa tu conexión o intenta de nuevo.');
      }
    });
  });

  // Cargar todos los productos al iniciar
  cargarProductos();
});

function cargarProductos() {
  $.ajax({
    url: '../controllers/ProductoController.php',
    type: 'POST',
    contentType: 'application/json',
    data: JSON.stringify({ accion: 'listar' }),
    dataType: 'json',
    success: function (datos) {
      const tbody = $('#tablaProductos tbody');
      tbody.empty();

      if (Array.isArray(datos)) {
        datos.forEach(p => {
          const fila = `
            <tr>
              <td>${p.referencia}</td>
              <td>${p.descripcion}</td>
              <td>${p.categoria}</td>
              <td>${p.clase}</td>
              <td>${parseFloat(p.precio).toFixed(2)}</td>
              <td>${parseInt(p.stock)}</td>
              <td>${p.activo == 1 ? 'Sí' : 'No'}</td>
              <td>${p.fecha_creacion ?? '-'}</td>
            </tr>`;
          tbody.append(fila);
        });
      } else {
        $('#tablaProductos tbody').html(
          '<tr><td colspan="8" class="text-center text-danger">Error al obtener los productos.</td></tr>'
        );
      }
    },
    error: function (jqXHR, textStatus, errorThrown) {
      console.error('Error al cargar productos:', textStatus, errorThrown);
      $('#tablaProductos tbody').html(
        '<tr><td colspan="8" class="text-center text-danger">No se pudo cargar el listado de productos.</td></tr>'
      );
    }
  });
}
