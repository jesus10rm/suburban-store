<%@ page contentType="text/html;charset=UTF-8" language="java" import="java.util.*, tienda.*, java.text.*" %>
<%
    Integer codigoUsuario = (Integer) session.getAttribute("codigo");
    if (codigoUsuario == null) {
%>
    <div class="alert alert-warning">Debes iniciar sesión para ver tus pedidos.</div>
<%
        return;
    }

    AccesoBD db = AccesoBD.getInstance();
    ArrayList<PedidoBD> pedidos = db.obtenerPedidosDeUsuario(codigoUsuario);
    NumberFormat formato = NumberFormat.getInstance(new Locale("es", "ES"));
%>

<% if (pedidos == null || pedidos.isEmpty()) { %>
    <div class="alert alert-info mt-3">No has realizado ningún pedido todavía.</div>
<% } else { %>
    <table class="table table-striped table-bordered mt-3">
        <thead>
            <tr>
                <th>Código</th>
                <th>Fecha</th>
                <th>Importe</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        <% for (PedidoBD p : pedidos) { %>
            <tr>
                <td><%= p.getCodigo() %></td>
                <td><%= p.getFecha() %></td>
                <td><%= formato.format(p.getImporte()) %> €</td>
                <%
                    String estadoTexto = "Desconocido";
                    switch (p.getEstado()) {
                        case 1: estadoTexto = "Pendiente de envío"; break;
                        case 2: estadoTexto = "Enviado"; break;
                        case 3: estadoTexto = "Entregado"; break;
                        case 4: estadoTexto = "Cancelado"; break;
                    }
                %>
                <td><%= estadoTexto %></td>

                <td>
                    <% if (p.getEstado() == 1) { %>
                        <form onsubmit="cancelarPedido('<%= p.getCodigo() %>'); return false;" id="form-cancelar-<%= p.getCodigo() %>">
                            <input type="hidden" name="codigo" value="<%= p.getCodigo() %>">
                            <button id="boton-cancelar-<%= p.getCodigo() %>" class="btn btn-danger btn-sm" type="submit">
                                Cancelar
                            </button>
                        </form>
                    <% } else { %>
                        -
                    <% } %>
                </td>                               
            </tr>
        <% } %>
        </tbody>
    </table>
<% } %>
