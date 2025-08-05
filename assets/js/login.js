$(document).ready(function() {
    $('#loginForm').on('submit', function(e) {
        e.preventDefault();

        const username = $('#username').val();
        const password = $('#password').val();
        const loginMessage = $('#loginMessage');

        loginMessage.text(''); // Limpiar mensajes anteriores

        $.ajax({
            url: 'php/login_process.php',
            type: 'POST',
            data: {
                username: username,
                password: password
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    loginMessage.removeClass('text-danger').addClass('text-success').text(response.message);
                    // Redirigir a la página principal o dashboard
                    window.location.href = response.redirect;
                } else {
                    loginMessage.removeClass('text-success').addClass('text-danger').text(response.message);
                }
            },
            error: function(xhr, status, error) {
                console.error("Error en la solicitud de login:", status, error);
                loginMessage.removeClass('text-success').addClass('text-danger').text("Ocurrió un error al intentar iniciar sesión. Inténtalo de nuevo.");
            }
        });
    });
});