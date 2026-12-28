package tienda;

import java.io.IOException;
import java.sql.*;
import java.time.LocalDate;
import java.util.ArrayList;

import jakarta.servlet.ServletException;
import jakarta.servlet.http.*;

public class Tramitacion extends HttpServlet
{
    @Override
    protected void doPost(HttpServletRequest request, HttpServletResponse response)
        throws ServletException, IOException
    {
        HttpSession session = request.getSession(false);

        if (session == null || session.getAttribute("codigo") == null) {
            response.sendRedirect("loginUsuario.jsp");
            return;
        }

        int codigoUsuario = (Integer) session.getAttribute("codigo");

        @SuppressWarnings("unchecked")
        ArrayList<Producto> carrito = (ArrayList<Producto>) session.getAttribute("carritoJSON");

        if (carrito == null || carrito.isEmpty()) {
            response.sendRedirect("productos.jsp");
            return;
        }

        AccesoBD db = AccesoBD.getInstance();

        try {
            Connection con = AccesoBD.conectar();
            con.setAutoCommit(false);

            for (Producto p : carrito) {
                ProductoBD bd = db.obtenerProductoPorCodigo(p.getCodigo());
                if (bd == null || bd.getStock() < p.getCantidad()) {
                    session.setAttribute("mensaje", "El producto '" + (bd != null ? bd.getNombre() : "desconocido") + "' no tiene suficiente stock.");
                    session.setAttribute("tipoMensaje", "danger");
                    con.rollback();
                    response.sendRedirect("resguardo.jsp");
                    return;
                }
            }

            double totalImporte = 0.0;
            for (Producto p : carrito) {
                p.setPrecio(db.obtenerProductoPorCodigo(p.getCodigo()).getPrecio());
                totalImporte += p.getPrecio() * p.getCantidad();
            }

            String sqlPedido = "INSERT INTO pedidos (persona, fecha, importe, estado) VALUES (?, ?, ?, ?)";
            PreparedStatement psPedido = con.prepareStatement(sqlPedido, Statement.RETURN_GENERATED_KEYS);
            psPedido.setInt(1, codigoUsuario);
            psPedido.setDate(2, Date.valueOf(LocalDate.now()));
            psPedido.setDouble(3, totalImporte);
            psPedido.setInt(4, 1); 
            psPedido.executeUpdate();

            ResultSet rs = psPedido.getGeneratedKeys();
            int codigoPedido = 0;
            if (rs.next()) {
                codigoPedido = rs.getInt(1);
            }

            String sqlDetalle = "INSERT INTO detalle (codigo_pedido, codigo_producto, unidades, precio_unitario) VALUES (?, ?, ?, ?)";
            PreparedStatement psDetalle = con.prepareStatement(sqlDetalle);
            PreparedStatement psUpdateStock = con.prepareStatement("UPDATE productos SET existencias = existencias - ? WHERE codigo = ? AND existencias >= ?");
            for (Producto p : carrito) {
                psDetalle.setInt(1, codigoPedido);
                psDetalle.setInt(2, p.getCodigo());
                psDetalle.setInt(3, p.getCantidad());
                psDetalle.setDouble(4, p.getPrecio());
                psDetalle.addBatch();

                psUpdateStock.setInt(1, p.getCantidad());
                psUpdateStock.setInt(2, p.getCodigo());
                psUpdateStock.setInt(3, p.getCantidad());
                psUpdateStock.addBatch();
            }

            psDetalle.executeBatch();
            // Si otro cliente se ha llevado el stock entretanto, se deshace todo el pedido.
            for (int filas : psUpdateStock.executeBatch()) {
                if (filas == 0) {
                    con.rollback();
                    con.close();
                    session.setAttribute("mensaje", "Ya no queda stock suficiente.");
                    session.setAttribute("tipoMensaje", "danger");
                    response.sendRedirect("resguardo.jsp");
                    return;
                }
            }

            con.commit();
            con.close();

            session.removeAttribute("carritoJSON");
            session.setAttribute("mensaje", "Pedido tramitado correctamente. Código: " + codigoPedido);
            session.setAttribute("tipoMensaje", "success");
            response.sendRedirect("pedidoFinalizado.jsp");

        } catch (Exception e) {
            e.printStackTrace();
            throw new ServletException("Error al procesar el pedido", e);
        }
    }
}
