package tienda;

import jakarta.servlet.ServletException;
import jakarta.servlet.http.*;

import java.io.BufferedReader;
import java.io.IOException;
import java.io.PrintWriter;

public class ValidarCarrito extends HttpServlet {

    @Override
    protected void doPost(HttpServletRequest request, HttpServletResponse response)
            throws ServletException, IOException {

        StringBuilder json = new StringBuilder();
        String line;
        BufferedReader reader = request.getReader();

        while ((line = reader.readLine()) != null) {
            json.append(line);
        }

        StringBuilder jsonRespuesta = new StringBuilder("[");
        boolean primero = true;

        AccesoBD acceso = AccesoBD.getInstance();

        String[] items = json.toString().split("\\{");

        for (String item : items) {
            if (!item.contains("codigo")) continue;
        
            try {
                int codigo = extraerEntero(item, "\"codigo\":");
                int cantidad = extraerEntero(item, "\"cantidad\":");
        
                ProductoBD producto = acceso.obtenerProductoPorCodigo(codigo);
        
                if (producto != null) {
                    boolean valido = producto.getStock() >= cantidad;
        
                    if (!primero) jsonRespuesta.append(",");
                    jsonRespuesta.append("{")
                            .append("\"codigo\":").append(producto.getCodigo()).append(",")
                            .append("\"descripcion\":\"").append(escapeJson(producto.getNombre())).append("\",")
                            .append("\"imagen\":\"").append(escapeJson(producto.getImagen())).append("\",")
                            .append("\"precio\":").append(producto.getPrecio()).append(",")
                            .append("\"existencias\":").append(producto.getStock()).append(",")
                            .append("\"cantidad\":").append(cantidad).append(",")
                            .append("\"valido\":").append(valido)
                            .append("}");
                    primero = false;
                }
        
            } catch (Exception e) {
            }
        }        

        jsonRespuesta.append("]");

        response.setContentType("application/json");
        PrintWriter out = response.getWriter();
        out.print(jsonRespuesta.toString());
        out.flush();
    }

    private int extraerEntero(String input, String clave) {
        int i = input.indexOf(clave);
        if (i == -1) return 0;
        int start = i + clave.length();
        int end = input.indexOf(",", start);
        if (end == -1) end = input.indexOf("}", start);
        return Integer.parseInt(input.substring(start, end).trim());
    }

    private String escapeJson(String s) {
        return s.replace("\"", "\\\"").replace("\n", "").replace("\r", "");
    }
}
