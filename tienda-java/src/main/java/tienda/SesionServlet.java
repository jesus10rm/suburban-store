package tienda;

import jakarta.servlet.http.*;
import java.io.IOException;

public class SesionServlet extends HttpServlet {
    @Override
    protected void doGet(HttpServletRequest req, HttpServletResponse resp) throws IOException {
        HttpSession session = req.getSession(false);
        boolean logueado = (session != null && session.getAttribute("codigo") != null);
        String nombre = "";

        if (logueado) {
            int codigo = (Integer) session.getAttribute("codigo");
            UsuarioBD usuario = AccesoBD.getInstance().obtenerUsuarioBD(codigo);
            if (usuario != null) {
                nombre = usuario.getNombre();
            }
        }

        resp.setContentType("application/json");
        resp.getWriter().write("{\"logueado\":" + logueado + ",\"nombre\":\"" + escapeJson(nombre) + "\"}");
    }

    private String escapeJson(String text) {
        return text.replace("\\", "\\\\").replace("\"", "\\\"");
    }
}
