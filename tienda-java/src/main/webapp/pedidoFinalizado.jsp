<%@ page import="tienda.Html" %>
<%@ page contentType="text/html;charset=UTF-8" language="java" %>
<%@ page import="jakarta.servlet.http.*, jakarta.servlet.*" %>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pedido Finalizado - SubUrban</title>
    <link rel="icon" type="image/ico" href="img/favicon.ico" sizes="64x64">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>

<mi-cabecera></mi-cabecera>
<mi-menu></mi-menu>

<div class="container mt-5 text-center">
    <h2>¡Gracias por tu compra!</h2>

    <%
        String mensaje = (String) session.getAttribute("mensaje");
        String tipo = (String) session.getAttribute("tipoMensaje");

        // Validar tipo de mensaje para evitar errores en Bootstrap
        if (tipo == null || (!tipo.equals("success") && !tipo.equals("danger") && !tipo.equals("warning") && !tipo.equals("info"))) {
            tipo = "info";
        }

        if (mensaje != null) {
    %>
        <div class="alert alert-<%= tipo %>" role="alert">
            <%= Html.esc(mensaje) %>
        </div>
    <%
            session.removeAttribute("mensaje");
            session.removeAttribute("tipoMensaje");
        } else {
    %>
        <div class="alert alert-info" role="alert">
            No hay ningún pedido reciente. Puedes explorar nuestro catálogo.
        </div>
    <%
        }
    %>

    <a href="productos.jsp" class="btn btn-primary mt-3">Volver al catálogo</a>
</div>

<mi-pie></mi-pie>

<script src="./js/mis-etiquetas.js"></script>
<script src="./js/pedidoFinalizado.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
