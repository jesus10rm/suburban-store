package tienda;

import java.io.IOException;
import jakarta.servlet.ServletException;
import jakarta.servlet.http.HttpServlet;
import jakarta.servlet.http.HttpServletRequest;
import jakarta.servlet.http.HttpServletResponse;
import jakarta.servlet.http.HttpSession;

public class Login extends HttpServlet {
    @Override
    protected void doPost(HttpServletRequest request, HttpServletResponse response)
            throws ServletException, IOException {
        String usuario = request.getParameter("usuario");
        String clavePlano = request.getParameter("clave");
        String clave = clavePlano;

        // Solo se permite volver a páginas conocidas, nunca a la ruta que pida el cliente.
        String url = "index.jsp".equals(request.getParameter("url")) ? "index.jsp" : "loginUsuario.jsp";

        HttpSession session = request.getSession(true);

        AccesoBD con = AccesoBD.getInstance();

        if ((usuario != null) && (clave != null)) {
            int codigo = con.comprobarUsuarioBD(usuario, clave);

            if (codigo > 0) {
                request.changeSessionId();
                session.setAttribute("codigo", codigo);

                UsuarioBD user = con.obtenerUsuarioBD(codigo);
                if(user != null) {
                    session.setAttribute("nombre", user.getNombre());
                }
            } else {
                session.setAttribute("mensaje", "Usuario y/o clave incorrectos");
                session.setAttribute("tipoMensaje", "danger");
            }
        }

        request.getRequestDispatcher(url).forward(request, response);
    }

}
