function controlarUsuario(url) {
    fetch(url)
        .then(response => response.text())
        .then(data => {
            console.log(data);
            window.location.reload();
        })
        .catch(error => console.error(error));
}

document.querySelectorAll("form").forEach(form => {
    form.addEventListener("submit", function (e) {
        const precioInput = form.querySelector(".precio-formateado");
        if (precioInput) {
            let valor = precioInput.value;
            valor = valor.replace(/\./g, "");
            valor = valor.replace(',', '.');
            precioInput.value = valor;
        }
    });
});



function cambiarEstadoPedido(codigo, estado) {
    const url = '../control/cambiarEstadoPedido.php';

    fetch(url, { method: 'POST', body: new URLSearchParams({ codigo, estado }) })
        .then(response => response.text())
        .then(data => {
            console.log(data);

            const params = new URLSearchParams(window.location.search);
            params.set("estado", "ok");

            window.location.href = window.location.pathname + "?" + params.toString();
        })
        .catch(error => console.error('Error al cambiar el estado:', error));
}

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.cambiar-estado').forEach(select => {
        select.addEventListener('change', () => {
            const codigo = select.getAttribute('data-codigo');
            const nuevoEstado = select.value;
            cambiarEstadoPedido(codigo, nuevoEstado);
        });
    });

    if (typeof $ !== 'undefined' && $.fn.select2) {
        $('.select2').select2({
            width: '100%',
            placeholder: 'Selecciona una opción',
            allowClear: true,
            language: {
                noResults: function () {
                    return "No se encontraron resultados";
                }
            }
        });
    }

    const alerta = document.getElementById('alertEstadoOK');
    if (alerta) {
        setTimeout(() => {
            alerta.classList.remove('show');

            alerta.addEventListener('transitionend', () => {
                alerta.style.display = 'none';
            });
        }, 3000);
    }
});

