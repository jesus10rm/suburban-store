let pedidoACancelar = null;

function cancelarPedido(codigo) {
    pedidoACancelar = codigo;
    const modal = new bootstrap.Modal(document.getElementById('modalConfirmarCancelacion'));
    modal.show();
}

document.addEventListener("DOMContentLoaded", () => {
    const btnConfirmar = document.getElementById("btnConfirmarCancelar");

    btnConfirmar.addEventListener("click", () => {
        if (!pedidoACancelar) return;

        fetch("CancelarPedido.html", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: "codigo=" + encodeURIComponent(pedidoACancelar)
        })
        .then(res => {
            if (res.redirected) {
                window.location.href = res.url;
            } else {
                const boton = document.getElementById("boton-cancelar-" + pedidoACancelar);
                boton.outerHTML = `<span class="text-muted">Cancelado</span>`;
            }
        })
        .catch(err => {
            alert("Error al cancelar el pedido.");
            console.error(err);
        });

        const modal = bootstrap.Modal.getInstance(document.getElementById('modalConfirmarCancelacion'));
        modal.hide();
    });
});
