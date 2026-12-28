package tienda;

import java.io.IOException;
import java.net.URI;
import jakarta.servlet.*;
import jakarta.servlet.http.*;

/** Protección CSRF: rechaza las peticiones POST que no vienen de esta misma web. */
public class OrigenFilter implements Filter {
    @Override
    public void doFilter(ServletRequest req, ServletResponse res, FilterChain chain)
            throws IOException, ServletException {
        HttpServletRequest request = (HttpServletRequest) req;

        if ("POST".equals(request.getMethod()) && !mismoOrigen(request)) {
            ((HttpServletResponse) res).sendError(HttpServletResponse.SC_FORBIDDEN);
            return;
        }
        chain.doFilter(req, res);
    }

    private boolean mismoOrigen(HttpServletRequest request) {
        String origen = request.getHeader("Origin");
        if (origen == null) origen = request.getHeader("Referer");
        if (origen == null) return false;
        try {
            String autoridad = URI.create(origen).getAuthority();
            return autoridad != null && autoridad.equalsIgnoreCase(request.getHeader("Host"));
        } catch (IllegalArgumentException e) {
            return false;
        }
    }
}
