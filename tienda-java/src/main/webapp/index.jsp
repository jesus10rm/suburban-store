<%@ page language="java" contentType="text/html; charset=UTF-8" import="java.util.*,tienda.*" pageEncoding="UTF-8" %>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>SubUrban - Inicio</title>
  <link rel="icon" type="image/x-icon" href="img/favicon.ico">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="css/styles.css">
</head>
<body>

<mi-cabecera></mi-cabecera>
<mi-menu></mi-menu>

<section class="hero">
  <h2>Conduce algo <span>extraordinario</span></h2>
  <p>Deportivos, SUV y motos seleccionados, listos para reservar.</p>
  <a href="productos.jsp" class="btn btn-primary">Ver catálogo</a>
</section>

<%
  AccesoBD con = AccesoBD.getInstance();
  List<ProductoBD> productos = con.obtenerTodosLosProductosBD();
%>

<div class="container my-5">
  <h2 class="text-center mb-4">Destacados de nuestra tienda</h2>

  <div id="carouselProductos" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">
      <%
        for (int i = 0; i < productos.size(); i++) {
          ProductoBD p = productos.get(i);
      %>
      <div class="carousel-item <%= (i == 0 ? "active" : "") %>">
        <div class="row justify-content-center">
          <div class="col-md-6 text-center">
            <div class="card shadow-lg border-0 bg-dark bg-opacity-50 text-white">
              <img src="<%=Html.esc(p.getImagen())%>" class="card-img-top img-carrusel" alt="<%=Html.esc(p.getNombre())%>">
              <div class="card-body">
                <h5 class="card-title"><%=Html.esc(p.getNombre())%></h5>
                <p class="card-text"><%=Html.esc(p.getDescripcion())%></p>
                <%
  java.text.NumberFormat formato = java.text.NumberFormat.getInstance(new java.util.Locale("es", "ES"));
  formato.setGroupingUsed(true);               // Activar separador de miles
  formato.setMaximumFractionDigits(0);         // No mostrar decimales
  String precioFormateado = formato.format((double) p.getPrecio()); // Forzamos double para evitar errores
%>
<p class="card-text fw-bold"><%= precioFormateado %> €</p>

                <% if (p.getStock() > 0) { %>
                  <a href="productos.jsp?categoria=0&busqueda=<%=Html.esc(p.getNombre())%>" class="btn outline">Ver en tienda</a>
                <% } else { %>
                  <button class="btn btn-danger" disabled>Sin stock</button>
                <% } %>
              </div>
            </div>
          </div>
        </div>
      </div>      
      <% } %>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselProductos" data-bs-slide="prev">
      <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselProductos" data-bs-slide="next">
      <span class="carousel-control-next-icon"></span>
    </button>
  </div>

  <div class="text-center mt-4">
    <a href="productos.jsp" class="btn btn-primary btn-lg">Ir a Productos</a>
  </div>
</div>

<!-- SECCIÓN DE VENTAJAS -->
<div class="container my-5">
  <div class="text-center mb-4">
    <h3>¿Por qué elegir SubUrban?</h3>
  </div>

  <div class="mx-auto">
    <div class="d-flex align-items-center mb-4">
      <i class="bi bi-truck fs-2 text-primary me-3"></i>
      <div>
        <h5 class="mb-1">Envío rápido</h5>
        <p class="mb-0">Recibe tu producto en tiempo récord con seguimiento en tiempo real.</p>
      </div>
    </div>

    <div class="d-flex align-items-center mb-4">
      <i class="bi bi-shield-check fs-2 text-success me-3"></i>
      <div>
        <h5 class="mb-1">Garantía certificada</h5>
        <p class="mb-0">Productos con garantía oficial y controles de calidad.</p>
      </div>
    </div>

    <div class="d-flex align-items-center">
      <i class="bi bi-emoji-smile fs-2 text-warning me-3"></i>
      <div>
        <h5 class="mb-1">Clientes satisfechos</h5>
        <p class="mb-0">Más de 5.000 clientes contentos. Únete a nuestra comunidad.</p>
      </div>
    </div>
  </div>
</div>

<mi-pie></mi-pie>

<script src="./js/mis-etiquetas.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</body>
</html>
