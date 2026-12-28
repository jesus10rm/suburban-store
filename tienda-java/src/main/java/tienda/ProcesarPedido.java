package tienda;

import jakarta.servlet.*;
import jakarta.servlet.http.*;
import jakarta.json.*;
import java.io.*;
import java.util.ArrayList;

public class ProcesarPedido extends HttpServlet
{
    @Override
    protected void doPost(HttpServletRequest request, HttpServletResponse response)
        throws ServletException, IOException
    {
        HttpSession session = request.getSession(true);

        session.removeAttribute("carritoJSON");

        ArrayList<Producto> carritoJSON = new ArrayList<>();
        AccesoBD db = AccesoBD.getInstance();

        JsonReader reader = Json.createReader(new InputStreamReader(request.getInputStream(), "UTF-8"));
        JsonArray jobj = reader.readArray();
        reader.close();

        for (JsonValue val : jobj) {
            JsonObject prod = val.asJsonObject();
            Producto nuevo = new Producto();
            nuevo.setCodigo(prod.getInt("codigo"));
            int cantidad = prod.getInt("cantidad");

            // Del navegador solo se aceptan código y cantidad: el precio sale de la base de datos.
            ProductoBD productoBD = db.obtenerProductoPorCodigo(nuevo.getCodigo());
            if (productoBD == null) continue;

            nuevo.setDescripcion(productoBD.getNombre());
            nuevo.setImagen(productoBD.getImagen());
            nuevo.setPrecio(productoBD.getPrecio());
            int existencias = productoBD.getStock();

            if (cantidad > existencias) {
                cantidad = existencias;
            }

            if (cantidad > 0) {
                nuevo.setCantidad(cantidad);
                carritoJSON.add(nuevo);
            }
        }

        if (!carritoJSON.isEmpty()) {
            session.setAttribute("carritoJSON", carritoJSON);
        }

        response.sendRedirect("resguardo.jsp");
    }
}
