package tienda;

import java.io.IOException;
import jakarta.servlet.ServletException;
import jakarta.servlet.http.*;

public class ActualizarUsuario extends HttpServlet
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

        // El usuario a modificar sale de la sesión, no del formulario.
        int codigo = (Integer) session.getAttribute("codigo");
        String nombre = request.getParameter("nombre");
        String apellidos = request.getParameter("apellidos");
        String domicilio = request.getParameter("domicilio");
        String poblacion = request.getParameter("poblacion");
        String provincia = request.getParameter("provincia");
        String cp = request.getParameter("cp");
        String telefono = request.getParameter("telefono");

        try {
            AccesoBD db = AccesoBD.getInstance();
            db.actualizarUsuario(codigo, nombre, apellidos, domicilio, poblacion, provincia, cp, telefono);

            session.setAttribute("mensaje", "Datos personales actualizados correctamente.");
            session.setAttribute("tipoMensaje", "success");
        } catch (Exception e) {
            e.printStackTrace();
            session.setAttribute("mensaje", "Error al actualizar los datos.");
            session.setAttribute("tipoMensaje", "danger");
        }

        response.sendRedirect("opcionesUsuario.jsp");
    }
}
