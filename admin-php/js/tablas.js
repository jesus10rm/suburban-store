$(document).ready(function () {
    $('#tablaPedidos').DataTable({
        pageLength: 5,
        lengthChange: false,
        language: {
            url: "https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json"
        }
    });

    $('#tablaUsuarios').DataTable({
        pageLength: 5,
        lengthChange: false,
        language: {
            url: "https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json"
        }
    });
});
