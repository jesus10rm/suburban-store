package tienda;

import java.io.IOException;
import jakarta.servlet.ServletException;
import jakarta.servlet.http.HttpServlet;
import jakarta.servlet.http.HttpServletRequest;
import jakarta.servlet.http.HttpServletResponse;

public class Registro extends HttpServlet {
    @Override
    protected void doPost(HttpServletRequest request, HttpServletResponse response)
            throws ServletException, IOException {
        String usuario = request.getParameter("usuario");
        String clavePlano = request.getParameter("clave");
        String clave = Claves.cifrar(clavePlano);
        String nombre = request.getParameter("nombre");
        String apellidos = request.getParameter("apellidos");
        String domicilio = request.getParameter("domicilio");
        String poblacion = request.getParameter("poblacion");
        String provincia = request.getParameter("provincia");
        String cp = request.getParameter("cp");
        String telefono = request.getParameter("telefono");

        AccesoBD con = AccesoBD.getInstance();

        boolean registrado = con.insertarUsuarioBD(usuario, clave, nombre, apellidos, domicilio, poblacion, provincia,
                cp, telefono);

        if (registrado) {
            request.getSession().setAttribute("mensaje", "Usuario registrado. Inicia sesión.");
            request.setAttribute("tipoMensaje", "success");
            response.sendRedirect("loginUsuario.jsp");
        } else {
            request.getSession().setAttribute("mensaje", "No se pudo registrar el usuario.");
            response.sendRedirect("registro.jsp");
        }
    }

}
