<%@ page language="java" contentType="text/html;charset=UTF-8" import="tienda.*" pageEncoding="UTF-8" %>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>SubUrban - Iniciar Sesión</title>
    <link rel="icon" type="image/ico" href="img/favicon.ico" sizes="64x64">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="css/styles.css">
</head>

<%
    boolean logueado = session != null && session.getAttribute("codigo") != null &&
                       ((Integer) session.getAttribute("codigo")) > 0;
%>

<body data-logueado="<%= logueado ? "true" : "false" %>">
    <mi-cabecera></mi-cabecera>
    <mi-menu></mi-menu>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <h2>Iniciar Sesión</h2>

                <%
                    String mensaje = (String) session.getAttribute("mensaje");
                    String tipo = (String) session.getAttribute("tipoMensaje");

                    if (mensaje != null) {
                        String encabezado = "Información";
                        if ("success".equals(tipo)) encabezado = "¡Éxito!";
                        else if ("danger".equals(tipo)) encabezado = "¡Error!";
                        else if ("warning".equals(tipo)) encabezado = "Atención";
                        else if ("info".equals(tipo)) encabezado = "Información";
                %>
                    <div class="alert alert-<%= tipo != null ? tipo : "info" %> alert-dismissible fade show" role="alert">
                        <strong><%= encabezado %>:</strong> <%= Html.esc(mensaje) %>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                    </div>
                <%
                        session.invalidate(); // Limpia la sesión temporal de logout (la del mensaje de despedida)
                    }
                %>

                <%
                    if (!logueado) {
                %>
                    <form method="post" action="login.html">
                        <input type="hidden" name="url" value="./loginUsuario.jsp">

                        <div class="mb-3">
                            <label for="usuario" class="form-label">Usuario</label>
                            <input type="text" class="form-control" name="usuario" id="usuario" placeholder="Tu nombre de usuario" required>
                        </div>

                        <div class="mb-3">
                            <label for="clave" class="form-label">Contraseña</label>
                            <input type="password" class="form-control" name="clave" id="clave" placeholder="Tu contraseña" required>
                        </div>

                        <button type="submit" class="btn btn-primary">Iniciar Sesión</button>
                        <button type="reset" class="btn btn-secondary">Cancelar</button>

                        <p class="mt-2">¿No tienes cuenta? <a href="registro.jsp">Regístrate</a></p>
                    </form>
                <%
                    } else {
                        response.sendRedirect("productos.jsp");
                    }
                %>
            </div>
        </div>
    </div>

    <mi-pie></mi-pie>

    <script src="./js/mis-etiquetas.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
    <script src="./js/login.js"></script>
</body>

</html>
