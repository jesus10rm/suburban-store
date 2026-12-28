package tienda;

import java.sql.*;
import java.util.ArrayList;
import java.util.List;

public final class AccesoBD {
    private static AccesoBD instanciaUnica = null;
    private Connection conexionBD = null;

    public static AccesoBD getInstance() {
        if (instanciaUnica == null) {
            instanciaUnica = new AccesoBD();
        }
        return instanciaUnica;
    }

    private AccesoBD() {
        abrirConexionBD();
    }

    /** Abre una conexión nueva con los datos definidos en variables de entorno. */
    public static Connection conectar() throws SQLException {
        return DriverManager.getConnection(
                "jdbc:mariadb://" + entorno("DB_HOST", "localhost") + ":3306/" + entorno("DB_NAME", "suburban"),
                entorno("DB_USER", "suburban"),
                entorno("DB_PASSWORD", ""));
    }

    private static String entorno(String nombre, String porDefecto) {
        String valor = System.getenv(nombre);
        return (valor == null || valor.isEmpty()) ? porDefecto : valor;
    }

    public void abrirConexionBD() {
        if (conexionBD == null) {
            String JDBC_DRIVER = "org.mariadb.jdbc.Driver";
            try {
                Class.forName(JDBC_DRIVER);
                conexionBD = conectar();
            } catch (Exception e) {
                System.err.println("No se ha podido conectar a la base de datos");
                System.err.println(e.getMessage());
                e.printStackTrace();
            }
        }
    }

    public boolean comprobarAcceso() {
        abrirConexionBD();
        return (conexionBD != null);
    }

    // NUEVA FUNCIÓN PARA OBTENER PRODUCTOS POR CATEGORÍA
    public List<ProductoBD> obtenerProductosBD(int categoria) {
        abrirConexionBD();
        ArrayList<ProductoBD> productos = new ArrayList<>();
    
        try {
            String query = "SELECT codigo, nombre, descripcion, precio, existencias, imagen, categoria FROM productos WHERE categoria = ?";
            PreparedStatement s = conexionBD.prepareStatement(query);
            s.setInt(1, categoria); // Activamos el filtrado por categoría
    
            ResultSet resultado = s.executeQuery();
    
            while (resultado.next()) {
                ProductoBD producto = new ProductoBD();
                producto.setCodigo(resultado.getInt("codigo"));
                producto.setNombre(resultado.getString("nombre"));
                producto.setDescripcion(resultado.getString("descripcion"));
                producto.setPrecio(resultado.getFloat("precio"));
                producto.setStock(resultado.getInt("existencias"));
                producto.setImagen(resultado.getString("imagen"));
                producto.setCategoria(resultado.getInt("categoria"));
    
                productos.add(producto);
            }
        } catch (Exception e) {
            System.err.println("Error ejecutando la consulta a la base de datos");
            System.err.println(e.getMessage());
        }
    
        return productos;
    }

    public List<ProductoBD> buscarProductosBD(String busqueda, int categoria) {
        abrirConexionBD();
        ArrayList<ProductoBD> productos = new ArrayList<>();
    
        try {
            String query = "SELECT codigo, nombre, descripcion, precio, existencias, imagen, categoria " +
                           "FROM productos WHERE LOWER(nombre) LIKE ? AND categoria = ?";
            PreparedStatement s = conexionBD.prepareStatement(query);
            s.setString(1, "%" + busqueda.toLowerCase() + "%");
            s.setInt(2, categoria);
    
            ResultSet resultado = s.executeQuery();
    
            while (resultado.next()) {
                ProductoBD producto = new ProductoBD();
                producto.setCodigo(resultado.getInt("codigo"));
                producto.setNombre(resultado.getString("nombre"));
                producto.setDescripcion(resultado.getString("descripcion"));
                producto.setPrecio(resultado.getFloat("precio"));
                producto.setStock(resultado.getInt("existencias"));
                producto.setImagen(resultado.getString("imagen"));
                producto.setCategoria(resultado.getInt("categoria"));
    
                productos.add(producto);
            }
        } catch (Exception e) {
            System.err.println("Error en la búsqueda de productos: " + e.getMessage());
        }
    
        return productos;
    }
    public List<ProductoBD> obtenerTodosLosProductosBD() {
        abrirConexionBD();
        ArrayList<ProductoBD> productos = new ArrayList<>();
    
        try {
            String query = "SELECT codigo, nombre, descripcion, precio, existencias, imagen, categoria FROM productos WHERE categoria != 6";
            PreparedStatement s = conexionBD.prepareStatement(query);
    
            ResultSet resultado = s.executeQuery();
    
            while (resultado.next()) {
                ProductoBD producto = new ProductoBD();
                producto.setCodigo(resultado.getInt("codigo"));
                producto.setNombre(resultado.getString("nombre"));
                producto.setDescripcion(resultado.getString("descripcion"));
                producto.setPrecio(resultado.getFloat("precio"));
                producto.setStock(resultado.getInt("existencias"));
                producto.setImagen(resultado.getString("imagen"));
                producto.setCategoria(resultado.getInt("categoria"));
    
                productos.add(producto);
            }
        } catch (Exception e) {
            System.err.println("Error obteniendo todos los productos: " + e.getMessage());
        }
    
        return productos;
    }    
    
    public List<ProductoBD> buscarProductosBD(String busqueda) {
        abrirConexionBD();
        ArrayList<ProductoBD> productos = new ArrayList<>();
    
        try {
            String query = "SELECT codigo, nombre, descripcion, precio, existencias, imagen, categoria " +
                           "FROM productos WHERE LOWER(nombre) LIKE ?";
            PreparedStatement s = conexionBD.prepareStatement(query);
            s.setString(1, "%" + busqueda.toLowerCase() + "%");
    
            ResultSet resultado = s.executeQuery();
    
            while (resultado.next()) {
                ProductoBD producto = new ProductoBD();
                producto.setCodigo(resultado.getInt("codigo"));
                producto.setNombre(resultado.getString("nombre"));
                producto.setDescripcion(resultado.getString("descripcion"));
                producto.setPrecio(resultado.getFloat("precio"));
                producto.setStock(resultado.getInt("existencias"));
                producto.setImagen(resultado.getString("imagen"));
                producto.setCategoria(resultado.getInt("categoria"));
    
                productos.add(producto);
            }
        } catch (Exception e) {
            System.err.println("Error en la búsqueda sin categoría: " + e.getMessage());
        }
    
        return productos;
    }
    

    // LOGIN

    public int comprobarUsuarioBD(String usuario, String clave) {
        abrirConexionBD();

        int codigo = -1;

        try {
            String con = "SELECT codigo, clave FROM usuarios WHERE usuario=? AND activo=1";
            PreparedStatement s = conexionBD.prepareStatement(con);
            s.setString(1, usuario);

            ResultSet resultado = s.executeQuery();


            if (resultado.next() && Claves.coincide(clave, resultado.getString("clave"))) {
                codigo = resultado.getInt("codigo");
            }
        } catch (Exception e) {

            // Error en la conexión con la BD
            System.err.println("Error verificando usuario/clave");
            System.err.println(e.getMessage());
            e.printStackTrace();
        }

        return codigo;
    }

    public boolean insertarUsuarioBD(String usuario, String clave, String nombre, String apellidos,
            String domicilio, String poblacion, String provincia, String cp, String telefono) {
        abrirConexionBD();
        boolean insertado = false;
        PreparedStatement ps = null;

        try {
            String sql = "INSERT INTO usuarios (usuario, clave, activo, admin, nombre, apellidos, domicilio, poblacion, provincia, cp, telefono) "
                    +
                    "VALUES (?, ?, 1, 0, ?, ?, ?, ?, ?, ?, ?)";
            ps = conexionBD.prepareStatement(sql);
            ps.setString(1, usuario);
            ps.setString(2, clave);
            ps.setString(3, nombre);
            ps.setString(4, apellidos);
            ps.setString(5, domicilio);
            ps.setString(6, poblacion);
            ps.setString(7, provincia);
            ps.setString(8, cp);
            ps.setString(9, telefono);

            insertado = ps.executeUpdate() > 0;
        } catch (SQLException e) {
            System.err.println("Error al insertar el usuario");
            e.printStackTrace();
        } finally {
            try {
                if (ps != null)
                    ps.close();
            } catch (SQLException e) {
                e.printStackTrace();
            }
        }

        return insertado;
    }

    public UsuarioBD obtenerUsuarioBD(int codigo) {
        abrirConexionBD();
        UsuarioBD usuario = null;

        try {
            String sql = "SELECT * FROM usuarios WHERE codigo = ?";
            PreparedStatement ps = conexionBD.prepareStatement(sql);
            ps.setInt(1, codigo);
            ResultSet rs = ps.executeQuery();

            if (rs.next()) {
                usuario = new UsuarioBD();
                usuario.setCodigo(rs.getInt("codigo"));
                usuario.setUsuario(rs.getString("usuario"));
                usuario.setNombre(rs.getString("nombre"));
                usuario.setApellidos(rs.getString("apellidos"));
                usuario.setDomicilio(rs.getString("domicilio"));
                usuario.setPoblacion(rs.getString("poblacion"));
                usuario.setProvincia(rs.getString("provincia"));
                usuario.setCp(rs.getString("cp"));
                usuario.setTelefono(rs.getString("telefono"));
            }

            ps.close();
        } catch (SQLException e) {
            System.err.println("Error al obtener datos del usuario");
            e.printStackTrace();
        }

        return usuario;
    }

    public ProductoBD obtenerProductoPorCodigo(int codigo) {
        abrirConexionBD();
        ProductoBD producto = null;

        try {
            String sql = "SELECT * FROM productos WHERE codigo = ?";
            PreparedStatement ps = conexionBD.prepareStatement(sql);
            ps.setInt(1, codigo);
            ResultSet rs = ps.executeQuery();

            if (rs.next()) {
                producto = new ProductoBD();
                producto.setCodigo(rs.getInt("codigo"));
                producto.setNombre(rs.getString("nombre"));
                producto.setDescripcion(rs.getString("descripcion"));
                producto.setPrecio(rs.getFloat("precio"));
                producto.setStock(rs.getInt("existencias"));
                producto.setImagen(rs.getString("imagen"));
                producto.setCategoria(rs.getInt("categoria"));
            }

            ps.close();
        } catch (SQLException e) {
            System.err.println("Error al obtener producto por código");
            e.printStackTrace();
        }

        return producto;
    }

    public void actualizarUsuario(int codigo, String nombre, String apellidos, String domicilio, String poblacion,
            String provincia, String cp, String telefono) {
        try {
            Connection con = conectar();

            String sql = "UPDATE usuarios SET nombre = ?, apellidos = ?, domicilio = ?, poblacion = ?, provincia = ?, cp = ?, telefono = ? WHERE codigo = ?";
            PreparedStatement ps = con.prepareStatement(sql);
            ps.setString(1, nombre);
            ps.setString(2, apellidos);
            ps.setString(3, domicilio);
            ps.setString(4, poblacion);
            ps.setString(5, provincia);
            ps.setString(6, cp);
            ps.setString(7, telefono);
            ps.setInt(8, codigo);

            ps.executeUpdate();
            con.close();
        } catch (Exception e) {
            e.printStackTrace();
        }
    }

    public ArrayList<PedidoBD> obtenerPedidosDeUsuario(int codigoUsuario) {
        ArrayList<PedidoBD> pedidos = new ArrayList<>();

        try {
            Connection con = conectar();
            String sql = "SELECT codigo, fecha, importe, estado FROM pedidos WHERE persona = ? ORDER BY fecha DESC";
            PreparedStatement ps = con.prepareStatement(sql);
            ps.setInt(1, codigoUsuario);
            ResultSet rs = ps.executeQuery();

            while (rs.next()) {
                PedidoBD pedido = new PedidoBD(
                        rs.getInt("codigo"),
                        rs.getDate("fecha"),
                        rs.getDouble("importe"),
                        rs.getInt("estado"));
                pedidos.add(pedido);
            }

            con.close();
        } catch (Exception e) {
            e.printStackTrace();
        }

        return pedidos;
    }

    public boolean cancelarPedidoUsuario(int codigoPedido, int codigoUsuario) {
        try (Connection con = conectar()) {
            con.setAutoCommit(false);
            // El cambio solo se aplica si el pedido es del usuario y sigue pendiente (estado 1).
            try (PreparedStatement cancelar = con.prepareStatement(
                         "UPDATE pedidos SET estado = 4 WHERE codigo = ? AND persona = ? AND estado = 1");
                 PreparedStatement devolver = con.prepareStatement(
                         "UPDATE productos p JOIN detalle d ON d.codigo_producto = p.codigo "
                         + "SET p.existencias = p.existencias + d.unidades WHERE d.codigo_pedido = ?")) {
                cancelar.setInt(1, codigoPedido);
                cancelar.setInt(2, codigoUsuario);
                if (cancelar.executeUpdate() == 0) {
                    con.rollback();
                    return false;
                }
                devolver.setInt(1, codigoPedido);
                devolver.executeUpdate();
                con.commit();
                return true;
            } catch (SQLException e) {
                con.rollback();
                throw e;
            }
        } catch (SQLException e) {
            e.printStackTrace();
            return false;
        }
    }
}
