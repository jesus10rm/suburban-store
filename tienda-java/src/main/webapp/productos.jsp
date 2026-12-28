<%@ page language="java" contentType="text/html; charset=UTF-8" import="java.util.List,tienda.*" pageEncoding="UTF-8" %>
<%@ page import="java.text.NumberFormat" %>
<%@ page import="java.util.Locale" %>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SubUrban - Productos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="img/favicon.ico">
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>

<mi-cabecera></mi-cabecera>
<mi-menu></mi-menu>

<div class="container mt-5">
    <div class="row">
        <div class="col-12 text-center mb-4">
            <h2>Nuestros Productos</h2>
        </div>
    </div>

    <!-- Filtro por categoría y búsqueda -->
    <form method="get" class="mb-4 text-center">
        <label for="categoria" class="form-label me-2">Categoría:</label>
        <select name="categoria" id="categoria" class="form-select d-inline-block w-auto me-3" onchange="this.form.submit()">
            <option value="0" <%= "0".equals(request.getParameter("categoria")) || request.getParameter("categoria") == null ? "selected" : "" %>>Todos</option>
            <option value="1" <%= "1".equals(request.getParameter("categoria")) ? "selected" : "" %>>Coupé</option>
            <option value="2" <%= "2".equals(request.getParameter("categoria")) ? "selected" : "" %>>SUV</option>
            <option value="3" <%= "3".equals(request.getParameter("categoria")) ? "selected" : "" %>>Deportivo</option>
            <option value="4" <%= "4".equals(request.getParameter("categoria")) ? "selected" : "" %>>Superdeportivo</option>
            <option value="5" <%= "5".equals(request.getParameter("categoria")) ? "selected" : "" %>>Moto</option>
        </select>
        

        <input type="text" name="busqueda" placeholder="Buscar..." class="form-control d-inline-block w-auto" value="<%= Html.esc(request.getParameter("busqueda")) %>">
        <button type="submit" class="btn btn-primary ms-2">Buscar</button>
    </form>

    <div class="row">
        <%
        AccesoBD con = AccesoBD.getInstance();

        int categoria = 0;
        String catParam = request.getParameter("categoria");
        if (catParam != null) {
            try {
                categoria = Integer.parseInt(catParam);
            } catch (Exception e) {}
        }

        String busqueda = request.getParameter("busqueda");
        List<ProductoBD> productos;

            if (busqueda != null && busqueda.trim().length() > 1) {
                productos = (categoria == 0) ? con.buscarProductosBD(busqueda) : con.buscarProductosBD(busqueda, categoria);
            } else {
                productos = (categoria == 0) ? con.obtenerTodosLosProductosBD() : con.obtenerProductosBD(categoria);
            }            

        int productosPorPagina = 6;
        int paginaActual = 1;
        String p = request.getParameter("pagina");
        if (p != null) {
            try {
                paginaActual = Integer.parseInt(p);
            } catch (Exception e) {}
        }

        int inicio = (paginaActual - 1) * productosPorPagina;
        int fin = Math.min(inicio + productosPorPagina, productos.size());

        for (int i = inicio; i < fin; i++) {
            ProductoBD producto = productos.get(i);
            int codigo = producto.getCodigo();
            String nombre = producto.getNombre();
            String descripcion = producto.getDescripcion();
            float precio = producto.getPrecio();
            int existencias = producto.getStock();
            String imagen = producto.getImagen();
        %>
        <div class="col-md-4 mb-4">
            <div class="card producto">
                <img src="<%=Html.esc(imagen)%>" class="card-img-top" alt="<%=Html.esc(nombre)%>">
                <div class="card-body text-center">
                    <h5 class="card-title"><%=Html.esc(nombre)%></h5>
                    <p class="card-text"><%=Html.esc(descripcion)%></p>
                    <%
                        NumberFormat formatoNumero = NumberFormat.getInstance(new Locale("es", "ES"));
                        String precioFormateado = formatoNumero.format(precio);
                    %>
                    <p class="card-text"><strong><%=precioFormateado%> €</strong></p>
                    <% if (existencias > 0) { %>
                        <button class="btn outline" onclick="anadirCarrito('<%=codigo%>', '<%=Html.js(nombre)%>', '<%=Html.js(imagen)%>', '<%=precio%>', '<%=existencias%>')">
                            Añadir al Carrito
                        </button>
                    <% } else { %>
                        <p class="text-danger mt-2">Sin stock</p>
                    <% } %>
                </div>
            </div>
        </div>
        <% } %>
    </div>

    <!-- Paginación -->
    <div class="d-flex justify-content-center mt-4">
        <% if (paginaActual > 1) { %>
            <a class="btn btn-secondary me-2" href="productos.jsp?categoria=<%=categoria%>&busqueda=<%=busqueda != null ? java.net.URLEncoder.encode(busqueda, "UTF-8") : ""%>&pagina=<%=paginaActual - 1%>">Anterior</a>
        <% } else { %>
            <button class="btn btn-secondary me-2" disabled>Anterior</button>
        <% } %>

        <% if (fin < productos.size()) { %>
            <a class="btn btn-secondary" href="productos.jsp?categoria=<%=categoria%>&busqueda=<%=busqueda != null ? java.net.URLEncoder.encode(busqueda, "UTF-8") : ""%>&pagina=<%=paginaActual + 1%>">Siguiente</a>
        <% } else { %>
            <button class="btn btn-secondary" disabled>Siguiente</button>
        <% } %>
    </div>
</div>

<mi-pie></mi-pie>

<script src="./js/mis-etiquetas.js"></script>
<script src="./js/carrito.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
