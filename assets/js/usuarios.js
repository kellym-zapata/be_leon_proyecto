$(document).ready(function() {
    listarUsuarios();
    listarRoles();

    // Eventos para los botones
    $('#btnBuscar').on('click', function() {
        const id = prompt("Ingresa el ID del usuario a buscar:");
        if (id) {
            buscarUsuario(id);
        }
    });

    $('#formUsuario').on('submit', function(e) {
        e.preventDefault();
        const usuarioId = $('#usuario_id').val();
        if (usuarioId) {
            actualizarUsuario();
        } else {
            crearUsuario();
        }
    });

    $('#btnLimpiar').on('click', function() {
        limpiarFormulario();
    });

    $('#btnEliminar').on('click', function() {
        eliminarUsuario();
    });

    // Evento de clic en la tabla para editar
    $('#tablaUsuarios').on('click', '.btn-editar-fila', function() {
        const id = $(this).data('id');
        buscarUsuario(id);
    });
});

/**
 * Carga y muestra todos los usuarios en la tabla.
 */
function listarUsuarios() {
    $.ajax({
        url: '../controllers/usuarioController.php',
        type: 'GET',
        dataType: 'json',
        success: function(data) {
            let tablaHtml = '';
            if (data.length > 0) {
                $.each(data, function(index, usuario) {
                    tablaHtml += `<tr data-id="${usuario.id}">
                                    <td>${usuario.username}</td>
                                    <td>${usuario.nombre_completo}</td>
                                    <td>${usuario.rol_nombre}</td>
                                    <td>${usuario.activo == 1 ? 'Sí' : 'No'}</td>
                                    <td>${usuario.id}</td>
                                    <td><button class="btn btn-info btn-sm btn-editar-fila" data-id="${usuario.id}">Editar</button></td>
                                  </tr>`;
                });
            } else {
                tablaHtml = '<tr><td colspan="6" class="text-center">No hay usuarios registrados.</td></tr>';
            }
            $('#tablaUsuarios').html(tablaHtml);
            contarUsuarios();
        },
        error: function(xhr, status, error) {
            console.error("Error al listar usuarios:", error);
        }
    });
}

/**
 * Carga y llena el select de roles.
 */
function listarRoles() {
    $.ajax({
        url: '../app/controllers/RolController.php', // Asegúrate de que este controlador exista
        type: 'GET',
        dataType: 'json',
        success: function(data) {
            let rolesHtml = '';
            $.each(data, function(index, rol) {
                rolesHtml += `<option value="${rol.id}">${rol.nombre}</option>`;
            });
            $('#rol_id').html(rolesHtml);
        },
        error: function(xhr, status, error) {
            console.error("Error al listar roles:", error);
        }
    });
}

/**
 * Busca un usuario por su ID y rellena el formulario.
 * @param {number} id El ID del usuario a buscar.
 */
function buscarUsuario(id) {
    $.ajax({
        url: '../controllers/usuarioController.php?id=' + id,
        type: 'GET',
        dataType: 'json',
        success: function(usuario) {
            if (usuario) {
                $('#usuario_id').val(usuario.id);
                $('#username').val(usuario.username);
                $('#nombre_completo').val(usuario.nombre_completo);
                $('#rol_id').val(usuario.rol_id);
                $('#activo').val(usuario.activo);
                $('#password').attr('placeholder', 'Dejar en blanco para no cambiar');
                alert("Usuario encontrado. Ahora puedes editarlo o eliminarlo.");
            } else {
                alert("Usuario no encontrado.");
            }
        },
        error: function(xhr, status, error) {
            console.error("Error al buscar usuario:", error);
            alert("Error al buscar el usuario.");
        }
    });
}

/**
 * Crea un nuevo usuario.
 */
function crearUsuario() {
    const usuarioData = {
        username: $('#username').val(),
        nombre_completo: $('#nombre_completo').val(),
        password: $('#password').val(),
        rol_id: $('#rol_id').val(),
        activo: $('#activo').val()
    };

    $.ajax({
        url: '../controllers/usuarioController.php',
        type: 'POST',
        contentType: 'application/json',
        data: JSON.stringify(usuarioData),
        success: function(response) {
            alert(response.message);
            limpiarFormulario();
            listarUsuarios();
        },
        error: function(xhr, status, error) {
            console.error("Error al crear usuario:", error);
            alert("Hubo un error al crear el usuario.");
        }
    });
}

/**
 * Actualiza un usuario existente.
 */
function actualizarUsuario() {
    const usuarioData = {
        id: $('#usuario_id').val(),
        username: $('#username').val(),
        nombre_completo: $('#nombre_completo').val(),
        password: $('#password').val(),
        rol_id: $('#rol_id').val(),
        activo: $('#activo').val()
    };

    $.ajax({
        url: '../controllers/usuarioController.php',
        type: 'POST',
        contentType: 'application/json',
        data: JSON.stringify(usuarioData),
        success: function(response) {
            alert(response.message);
            limpiarFormulario();
            listarUsuarios();
        },
        error: function(xhr, status, error) {
            console.error("Error al actualizar usuario:", error);
            alert("Hubo un error al actualizar el usuario.");
        }
    });
}

/**
 * Elimina un usuario por su ID.
 */
function eliminarUsuario() {
    const usuarioId = $('#usuario_id').val();
    if (usuarioId && confirm('¿Estás seguro de que deseas eliminar este usuario?')) {
        $.ajax({
            url: '../controllers/usuarioController.php',
            type: 'DELETE',
            contentType: 'application/json',
            data: JSON.stringify({ id: usuarioId }),
            success: function(response) {
                alert(response.message);
                limpiarFormulario();
                listarUsuarios();
            },
            error: function(xhr, status, error) {
                console.error("Error al eliminar usuario:", error);
                alert("Hubo un error al eliminar el usuario.");
            }
        });
    } else {
        alert("Selecciona un usuario para eliminar.");
    }
}

/**
 * Limpia todos los campos del formulario.
 */
function limpiarFormulario() {
    $('#formUsuario')[0].reset();
    $('#usuario_id').val('');
    $('#password').attr('placeholder', 'Nueva contraseña');
}

