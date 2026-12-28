package tienda;

import java.io.IOException;
import jakarta.servlet.ServletException;
import jakarta.servlet.http.*;

public class CancelarPedido extends HttpServlet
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
        int codigoPedido = Integer.parseInt(request.getParameter("codigo"));

        AccesoBD db = AccesoBD.getInstance();

        try {
            boolean cancelado = db.cancelarPedidoUsuario(codigoPedido, codigoUsuario);

            if (cancelado) {
                session.setAttribute("mensaje", "Pedido cancelado correctamente.");
                session.setAttribute("tipoMensaje", "success");
            } else {
                session.setAttribute("mensaje", "No se pudo cancelar el pedido (puede que ya esté tramitado).");
                session.setAttribute("tipoMensaje", "warning");
            }
        } catch (Exception e) {
            e.printStackTrace();
            session.setAttribute("mensaje", "Error al cancelar el pedido.");
            session.setAttribute("tipoMensaje", "danger");
        }

        response.sendRedirect("opcionesUsuario.jsp");
    }
}
