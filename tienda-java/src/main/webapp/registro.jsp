<%@ page import="tienda.Html" %>
<%@ page language="java" contentType="text/html;charset=UTF-8" pageEncoding="UTF-8" %>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>SubUrban - Registro</title>
    <link rel="icon" type="image/ico" href="img/favicon.ico" sizes="64x64">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css">
</head>

<body>
    <mi-cabecera></mi-cabecera>
    <mi-menu></mi-menu>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <h2>Registro de Usuario</h2>

                <%-- Mostrar mensaje de error si lo hay --%>
                <%
                    String mensaje = (String) session.getAttribute("mensaje");
                    if (mensaje != null) {
                %>
                    <div class="alert alert-danger" role="alert">
                        <%= Html.esc(mensaje) %>
                    </div>
                <%
                        session.removeAttribute("mensaje");
                    }
                %>

                <form method="post" action="registro.html">
                    <input type="hidden" name="url" value="registro.jsp" />

                    <div class="row mb-3">
                        <div class="col">
                            <label for="usuario" class="form-label">Usuario</label>
                            <input type="text" class="form-control" name="usuario" id="usuario" placeholder="Nombre de Usuario" required>
                        </div>
                        <div class="col">
                            <label for="clave" class="form-label">Contraseña</label>
                            <input type="password" class="form-control" name="clave" id="clave" placeholder="Contraseña" required>
                        </div>
                        <div class="col">
                            <label for="confirmarClave" class="form-label">Confirmar Contraseña</label>
                            <input type="password" class="form-control" name="confirmarClave" id="confirmarClave" placeholder="Confirmar contraseña" required>
                            <div id="mensajeClave" class="form-text text-danger" style="display: none;">Las contraseñas no coinciden</div>
                        </div>
                                                
                    </div>

                    <div class="row mb-3">
                        <div class="col">
                            <label for="nombre" class="form-label">Nombre</label>
                            <input type="text" class="form-control" name="nombre" id="nombre" placeholder="Ej: Jesús" required>
                        </div>
                        <div class="col">
                            <label for="apellidos" class="form-label">Apellidos</label>
                            <input type="text" class="form-control" name="apellidos" id="apellidos" placeholder="Ej: Rivera" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="domicilio" class="form-label">Domicilio</label>
                        <input type="text" class="form-control" name="domicilio" id="domicilio" placeholder="Ej: Avenida Las Flores" required>
                    </div>

                    <div class="row mb-3">
                        <div class="col">
                            <label for="poblacion" class="form-label">Población</label>
                            <input type="text" class="form-control" name="poblacion" id="poblacion" placeholder="Ej: Madrid" required>
                        </div>
                        <div class="col">
                            <label for="provincia" class="form-label">Provincia</label>
                            <input type="text" class="form-control" name="provincia" id="provincia" placeholder="Ej: Madrid" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col">
                            <label for="cp" class="form-label">Código Postal</label>
                            <input type="text" class="form-control" name="cp" id="cp" pattern="\d{5}" placeholder="Debe tener 5 caracteres" required>
                        </div>                        
                        <div class="col">
                            <label for="telefono" class="form-label">Teléfono</label>
                            <input type="text" class="form-control" name="telefono" id="telefono" pattern="\d{9}" placeholder="Debe tener 9 caracteres" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Registrarse</button>
                    <button type="reset" class="btn btn-secondary">Cancelar</button>
                </form>
            </div>
        </div>
    </div>

    <mi-pie></mi-pie>

    <script src="./js/mis-etiquetas.js"></script>
    <script src="./js/registro.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
