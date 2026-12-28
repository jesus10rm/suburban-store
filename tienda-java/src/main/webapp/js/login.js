setTimeout(() => {
    const alert = document.querySelector(".alert");
    if (alert) {
        alert.classList.remove("show");
        alert.classList.add("fade");
        setTimeout(() => alert.remove(), 500); // Espera a que termine el fade
    }
}, 4000);

const isLogged = document.body.dataset.logueado === "true";

if (isLogged) {
    sessionStorage.setItem("usuarioLogueado", "true");
} else {
    sessionStorage.removeItem("usuarioLogueado");
}
