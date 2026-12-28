package tienda;

import java.io.IOException;
import jakarta.servlet.ServletException;
import jakarta.servlet.http.HttpServlet;
import jakarta.servlet.http.HttpServletRequest;
import jakarta.servlet.http.HttpServletResponse;
import jakarta.servlet.http.HttpSession;

public class Logout extends HttpServlet {
    @Override
    protected void doPost(HttpServletRequest request, HttpServletResponse response)
        throws ServletException, IOException {

        HttpSession session = request.getSession(false);
        String nombre = "usuario";

        if (session != null) {
            Object nombreAttr = session.getAttribute("nombre");
            if (nombreAttr != null) {
                nombre = nombreAttr.toString();
            }
            session.invalidate();
        }

        HttpSession nuevaSesion = request.getSession(true);
        nuevaSesion.setAttribute("mensaje", "Hasta pronto, " + nombre + ". Has cerrado sesión correctamente.");
        nuevaSesion.setAttribute("tipoMensaje", "info");

        response.sendRedirect("loginUsuario.jsp");
    }
}
