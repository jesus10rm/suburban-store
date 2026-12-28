<%@ page contentType="text/html;charset=UTF-8" language="java" import="tienda.*, java.util.*" %>
<%
    Integer codigo = (Integer) session.getAttribute("codigo");
    if (codigo == null || codigo <= 0) {
        response.sendRedirect("loginUsuario.jsp");
        return;
    }
    AccesoBD db = AccesoBD.getInstance();
    UsuarioBD usuario = db.obtenerUsuarioBD(codigo);
%>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Opciones de Usuario - SubUrban</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="img/favicon.ico">
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>

<mi-cabecera></mi-cabecera>
<mi-menu></mi-menu>

<div class="container mt-5">
    <h2>Opciones de Usuario</h2>

    <h4>Modificar Datos Personales</h4>
    <form method="post" action="ActualizarUsuario.html">
        <input type="hidden" name="codigo" value="<%= usuario.getCodigo() %>">

        <div class="mb-3"><label>Nombre:</label>
            <input type="text" name="nombre" value="<%= Html.esc(usuario.getNombre()) %>" class="form-control" required>
        </div>
        <div class="mb-3"><label>Apellidos:</label>
            <input type="text" name="apellidos" value="<%= Html.esc(usuario.getApellidos()) %>" class="form-control" required>
        </div>
        <div class="mb-3"><label>Domicilio:</label>
            <input type="text" name="domicilio" value="<%= Html.esc(usuario.getDomicilio()) %>" class="form-control" required>
        </div>
        <div class="mb-3"><label>Población:</label>
            <input type="text" name="poblacion" value="<%= Html.esc(usuario.getPoblacion()) %>" class="form-control" required>
        </div>
        <div class="mb-3"><label>Provincia:</label>
            <input type="text" name="provincia" value="<%= Html.esc(usuario.getProvincia()) %>" class="form-control" required>
        </div>
        <div class="mb-3"><label>Código Postal:</label>
            <input type="text" name="cp" value="<%= Html.esc(usuario.getCp()) %>" class="form-control" required>
        </div>
        <div class="mb-3"><label>Teléfono:</label>
            <input type="text" name="telefono" value="<%= Html.esc(usuario.getTelefono()) %>" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Actualizar</button>
    </form>

    <hr>

    <h4 class="mt-4">Historial de Pedidos</h4>
    <jsp:include page="historialPedidos.jsp" />

</div>

<mi-pie></mi-pie>

<!-- Modal de confirmación -->
<div class="modal fade" id="modalConfirmarCancelacion" tabindex="-1" aria-labelledby="tituloModal" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title" id="tituloModal">Confirmar Cancelación</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        ¿Estás seguro de que deseas cancelar este pedido?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
        <button type="button" class="btn btn-danger" id="btnConfirmarCancelar">Sí, Cancelar</button>
      </div>
    </div>
  </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/mis-etiquetas.js"></script>
<script src="https://cdn.jsdelivr.net/npm/vue@2"></script>
<script src="js/actualizarPedido.js"></script> <!-- ← esta línea -->
</body>
</html>

