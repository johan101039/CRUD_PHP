document.addEventListener("DOMContentLoaded", function () {

    let correo = document.getElementById("correo");
    let usuario = document.getElementById("usuario");
    let pass = document.getElementById("pass");
    let pass2 = document.getElementById("pass2");
    let boton = document.getElementById("guardar");

    let errorCorreo = document.getElementById("errorCorreo");
    let errorUsuario = document.getElementById("errorUsuario");
    let errorPass = document.getElementById("errorPass");
    let errorPass2 = document.getElementById("errorPass2");

    // Estados de validación
    let correoValido = false;
    let usuarioValido = false;

    function habilitarBoton() {
        // El botón se activa solo si todo es válido
        let valido = correoValido && usuarioValido &&
            pass.value.length >= 4 &&
            pass.value === pass2.value &&
            usuario.value.trim().length >= 3;
        boton.disabled = !valido;
    }

    /* VALIDACIÓN CORREO + AJAX */
    correo.addEventListener("blur", function () {
        if (correo.value.trim() === "") {
            errorCorreo.innerText = "Ingrese un correo";
            correoValido = false;
            habilitarBoton();
            return;
        }

        fetch("verificar_correo.php?correo=" + correo.value)
            .then(res => res.text())
            .then(data => {
                if (data === "existe") {
                    errorCorreo.innerText = "Correo ya registrado";
                    correoValido = false;
                } else {
                    errorCorreo.innerText = "";
                    correoValido = true;
                }
                habilitarBoton();
            });
    });

    /* VALIDACIÓN USUARIO + AJAX */
    usuario.addEventListener("blur", function () {
        if (usuario.value.trim().length < 3) {
            errorUsuario.innerText = "Usuario mínimo 3 caracteres";
            usuarioValido = false;
            habilitarBoton();
            return;
        }

        fetch("verificar_usuario.php?usuario=" + usuario.value)
            .then(res => res.text())
            .then(data => {
                if (data === "existe") {
                    errorUsuario.innerText = "Usuario ya registrado";
                    usuarioValido = false;
                } else {
                    errorUsuario.innerText = "";
                    usuarioValido = true;
                }
                habilitarBoton();
            });
    });

    /* VALIDACIÓN CONTRASEÑA */
    function validarPass() {
        errorPass.innerText = pass.value.length < 4 ? "Contraseña mínimo 4 caracteres" : "";
        errorPass2.innerText = (pass.value !== pass2.value) ? "Las contraseñas no coinciden" : "";
        habilitarBoton();
    }

    pass.addEventListener("input", validarPass);
    pass2.addEventListener("input", validarPass);

});
