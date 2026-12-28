const clave = document.getElementById("clave");
const confirmar = document.getElementById("confirmarClave");
const mensaje = document.getElementById("mensajeClave");
const botonSubmit = document.querySelector("form button[type='submit']");

function verificarCoincidencia() {
    if (clave.value === "" || confirmar.value === "") {
        mensaje.style.display = "none";
        botonSubmit.disabled = false;
        return;
    }

    if (clave.value !== confirmar.value) {
        mensaje.style.display = "block";
        botonSubmit.disabled = true;
    } else {
        mensaje.style.display = "none";
        botonSubmit.disabled = false;
    }
}

clave.addEventListener("input", verificarCoincidencia);
confirmar.addEventListener("input", verificarCoincidencia);


document.querySelector("form").addEventListener("submit", function (e) {
    const clave = document.getElementById("clave").value;
    const confirmar = document.getElementById("confirmarClave").value;

    if (clave !== confirmar) {
        e.preventDefault();
        alert("Las contraseñas no coinciden.");
    }
});
