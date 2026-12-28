<%@ page contentType="text/html;charset=UTF-8" language="java" import="java.util.*, tienda.*, java.text.*" %>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Confirmar Pedido</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>

<mi-cabecera></mi-cabecera>
<mi-menu></mi-menu>

<div class="container mt-5">
    <h2>Resumen del Pedido</h2>

    <%
        @SuppressWarnings("unchecked")
        ArrayList<Producto> carrito = (ArrayList<Producto>) session.getAttribute("carritoJSON");
        boolean hayFalloStock = false;
        boolean hayProductosTramitables = false;
        double total = 0.0;
        NumberFormat formato = NumberFormat.getInstance(new Locale("es", "ES"));
        AccesoBD db = AccesoBD.getInstance();

        if (carrito != null && !carrito.isEmpty()) {
    %>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Producto</th>
                <th>Unidades</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
        <%
            for (Producto p : carrito) {
                ProductoBD bd = db.obtenerProductoPorCodigo(p.getCodigo());
                String nombre = bd != null ? bd.getNombre() : "Desconocido";
                int stock = bd != null ? bd.getStock() : 0;
                boolean valido = stock >= p.getCantidad();

                if (!valido) {
                    hayFalloStock = true;
                } else if (p.getCantidad() > 0) {
                    hayProductosTramitables = true;
                }

                double subtotal = p.getPrecio() * p.getCantidad();
                total += subtotal;
        %>
            <tr class="<%= valido ? "" : "tachado" %>">
                <td><%= Html.esc(nombre) %></td>
                <td><%= p.getCantidad() %></td>
                <td><%= formato.format(p.getPrecio()) %> €</td>
                <td><%= stock %></td>
                <td><%= valido ? "Disponible" : "Sin stock suficiente" %></td>
            </tr>
        <% } %>
        </tbody>
    </table>

    <h5 class="text-end">Total del pedido: <strong><%= formato.format(total) %> €</strong></h5>

    <% if (hayFalloStock) { %>
        <div class="alert alert-warning">Algunos productos no tienen stock suficiente. Modifica el carrito antes de continuar.</div>
    <% } %>

    <%
        } else {
    %>
        <div class="alert alert-warning">Carrito vacío.</div>
    <%
        }
    %>

    <%
        Integer codigo = (Integer) session.getAttribute("codigo");
        if (codigo == null || codigo <= 0) {
            response.sendRedirect("loginUsuario.jsp");
            return;
        }
        UsuarioBD usuario = db.obtenerUsuarioBD(codigo);
    %>

    <h3>Datos de Envío y Facturación</h3>
    <form method="post" action="Tramitacion.html">

        <input type="hidden" name="codigo" value="<%= usuario.getCodigo() %>">

        <div class="mb-3"><label>Nombre:</label>
            <input type="text" name="nombre" value="<%= Html.esc(usuario.getNombre()) %>" required class="form-control">
        </div>

        <div class="mb-3"><label>Apellidos:</label>
            <input type="text" name="apellidos" value="<%= Html.esc(usuario.getApellidos()) %>" required class="form-control">
        </div>

        <div class="mb-3"><label>Domicilio:</label>
            <input type="text" name="domicilio" value="<%= Html.esc(usuario.getDomicilio()) %>" required class="form-control">
        </div>

        <div class="mb-3"><label>Población:</label>
            <input type="text" name="poblacion" value="<%= Html.esc(usuario.getPoblacion()) %>" required class="form-control">
        </div>

        <div class="mb-3"><label>Provincia:</label>
            <input type="text" name="provincia" value="<%= Html.esc(usuario.getProvincia()) %>" required class="form-control">
        </div>

        <div class="mb-3"><label>Código Postal:</label>
            <input type="text" name="cp" value="<%= Html.esc(usuario.getCp()) %>" required class="form-control">
        </div>

        <div class="mb-3"><label>Teléfono:</label>
            <input type="text" name="telefono" value="<%= Html.esc(usuario.getTelefono()) %>" required class="form-control">
        </div>

        <div class="mb-3"><label>Forma de pago:</label>
            <select name="pago" required class="form-select">
                <option value="tarjeta">Tarjeta</option>
                <option value="reembolso">Contra reembolso</option>
            </select>
        </div>

        <% if (!hayProductosTramitables) { %>
            <div class="alert alert-danger">No hay productos válidos para tramitar el pedido.</div>
            <a href="carrito.html" class="btn btn-warning">Volver al carrito</a>
        <% } else if (hayFalloStock) { %>
            <div class="alert alert-warning">Algunos productos no tienen stock suficiente. Modifica el carrito antes de continuar.</div>
            <a href="carrito.html" class="btn btn-warning">Volver al carrito</a>
        <% } else { %>
            <button type="submit" class="btn btn-primary">Tramitar pedido</button>
        <% } %>

        <a href="productos.jsp" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

<mi-pie></mi-pie>
<script src="./js/mis-etiquetas.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
