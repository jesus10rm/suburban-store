<?php

class AccesoBD
{
    private static function conectar()
    {
        $bbdd = mysqli_connect(
            getenv('DB_HOST') ?: 'localhost',
            getenv('DB_USER') ?: 'suburban',
            getenv('DB_PASSWORD') ?: '',
            getenv('DB_NAME') ?: 'suburban'
        );
        if (mysqli_connect_error()) {
            printf("Error conectando a la base de datos: %s\n", mysqli_connect_error());
            exit();
        }
        mysqli_set_charset($bbdd, 'utf8mb4');
        return $bbdd;
    }

    private static function desconectar($bbdd)
    {
        mysqli_close($bbdd);
    }

    public static function comprobarUsuarioAdmin($login, $clave)
    {
        $bbdd = AccesoBD::conectar();
        $st = mysqli_prepare($bbdd, "SELECT clave FROM usuarios WHERE usuario=? AND admin=1 AND activo=1");
        mysqli_stmt_bind_param($st, "s", $login);
        mysqli_stmt_execute($st);
        $fila = mysqli_fetch_assoc(mysqli_stmt_get_result($st));
        AccesoBD::desconectar($bbdd);

        return $fila !== null && password_verify($clave, $fila['clave']);
    }

    public static function obtenerListadoUsuarios()
    {

        $bbdd = AccesoBD::conectar();

        $usuarios = [];

        if ($resultado = mysqli_query($bbdd, "SELECT codigo, usuario, activo, nombre, apellidos, domicilio, poblacion, provincia, cp, telefono, admin  FROM usuarios")) {
            while ($fila = mysqli_fetch_array($resultado)) {
                array_push($usuarios, $fila);
            }

        }

        AccesoBD::desconectar($bbdd);

        return $usuarios;
    }

    public static function insertarProducto($descripcion, $precio, $existencias, $imagen)
    {


        $bbdd = AccesoBD::conectar();
        $result = FALSE;

        if ($st = mysqli_prepare($bbdd, "INSERT INTO productos (codigo,descripcion,precio,existencias,imagen) VALUES (NULL,?,?,?,?)")) {
            mysqli_stmt_bind_param($st, "sdis", $descripcion, $precio, $existencias, $imagen);
            mysqli_stmt_execute($st);

            $result = $st->affected_rows > 0;

            AccesoBD::desconectar($bbdd);
        }

        return $result;
    }


    public static function obtenerListadoProductos()
    {

        $bbdd = AccesoBD::conectar();

        $productos = [];

        if ($resultado = mysqli_query($bbdd, "SELECT codigo, nombre, descripcion, precio, existencias, imagen, categoria FROM productos")) {
            while ($fila = mysqli_fetch_array($resultado)) {
                array_push($productos, $fila);
            }

        }

        AccesoBD::desconectar($bbdd);

        return $productos;
    }

    public static function obtenerListadoPedidos()
    {

        $bbdd = AccesoBD::conectar();

        $pedidos = [];

        if (
            $resultado = mysqli_query($bbdd, "
        SELECT 
        pedidos.codigo, 
        pedidos.fecha, 
        pedidos.importe, 
        pedidos.estado, 
        usuarios.usuario as usuario
        FROM pedidos
        JOIN usuarios ON pedidos.persona = usuarios.codigo
        ")
        ) {
            while ($fila = mysqli_fetch_array($resultado)) {
                array_push($pedidos, $fila);
            }

        }

        AccesoBD::desconectar($bbdd);

        return $pedidos;
    }

    public static function actualizarProducto($codigo, $nombre, $descripcion, $precio, $existencias, $imagen, $categoria)
    {
        $bbdd = AccesoBD::conectar();
        $result = FALSE;

        if ($stmt = mysqli_prepare($bbdd, "UPDATE productos SET nombre = ?, descripcion = ?, precio = ?, existencias = ?, imagen = ?, categoria = ? WHERE codigo = ?")) {
            mysqli_stmt_bind_param($stmt, "ssdisii", $nombre, $descripcion, $precio, $existencias, $imagen, $categoria, $codigo);
            mysqli_stmt_execute($stmt);

            $result = mysqli_stmt_affected_rows($stmt) > 0;

            mysqli_stmt_close($stmt);
            AccesoBD::desconectar($bbdd);
        }

        return $result;
    }

    public static function agregarProducto($nombre, $descripcion, $precio, $existencias, $imagen, $categoria)
    {
        $bbdd = AccesoBD::conectar();
        $result = FALSE;

        if ($stmt = mysqli_prepare($bbdd, "INSERT INTO productos (nombre, descripcion, precio, existencias, imagen, categoria) VALUES (?, ?, ?, ?, ?, ?)")) {
            mysqli_stmt_bind_param($stmt, "ssdisi", $nombre, $descripcion, $precio, $existencias, $imagen, $categoria);
            mysqli_stmt_execute($stmt);

            $result = mysqli_stmt_affected_rows($stmt) > 0;

            mysqli_stmt_close($stmt);
            AccesoBD::desconectar($bbdd);
        }

        return $result;
    }

    public static function eliminarProducto($codigo)
    {
        $bbdd = AccesoBD::conectar();
        $result = false;

        if ($stmt = mysqli_prepare($bbdd, "DELETE FROM productos WHERE codigo = ?")) {
            mysqli_stmt_bind_param($stmt, "i", $codigo);
            mysqli_stmt_execute($stmt);

            $result = mysqli_stmt_affected_rows($stmt) > 0;

            mysqli_stmt_close($stmt);
            AccesoBD::desconectar($bbdd);
        }

        return $result;
    }

    // Al cancelar un pedido sus unidades vuelven al stock; al reactivarlo se descuentan otra vez.
    public static function cambiarEstadoPedido($codigo, $estado)
    {
        $estado = (int) $estado;
        if ($estado < 1 || $estado > 4) {
            return false;
        }
        $bbdd = AccesoBD::conectar();
        mysqli_begin_transaction($bbdd);

        $st = mysqli_prepare($bbdd, "SELECT estado FROM pedidos WHERE codigo = ? FOR UPDATE");
        mysqli_stmt_bind_param($st, "i", $codigo);
        mysqli_stmt_execute($st);
        $pedido = mysqli_fetch_assoc(mysqli_stmt_get_result($st));
        $anterior = $pedido ? (int) $pedido['estado'] : null;
        $ok = $anterior !== null && $anterior !== $estado;

        if ($ok && ($anterior === 4 || $estado === 4)) {
            $signo = $estado === 4 ? 1 : -1;
            $st = mysqli_prepare($bbdd, "SELECT codigo_producto, unidades FROM detalle WHERE codigo_pedido = ?");
            mysqli_stmt_bind_param($st, "i", $codigo);
            mysqli_stmt_execute($st);
            foreach (mysqli_fetch_all(mysqli_stmt_get_result($st), MYSQLI_ASSOC) as $linea) {
                $cambio = $signo * (int) $linea['unidades'];
                $up = mysqli_prepare($bbdd, "UPDATE productos SET existencias = existencias + ? WHERE codigo = ? AND existencias + ? >= 0");
                mysqli_stmt_bind_param($up, "iii", $cambio, $linea['codigo_producto'], $cambio);
                mysqli_stmt_execute($up);
                if (mysqli_stmt_affected_rows($up) !== 1) {
                    $ok = false; // no hay stock para reactivar el pedido
                    break;
                }
            }
        }

        if ($ok) {
            $st = mysqli_prepare($bbdd, "UPDATE pedidos SET estado = ? WHERE codigo = ?");
            mysqli_stmt_bind_param($st, "ii", $estado, $codigo);
            mysqli_stmt_execute($st);
            mysqli_commit($bbdd);
        } else {
            mysqli_rollback($bbdd);
        }
        AccesoBD::desconectar($bbdd);

        return $ok;
    }

    public static function actualizarUsuario($codigo, $nombre, $apellidos, $domicilio, $poblacion, $provincia, $cp, $telefono)
    {
        $bbdd = AccesoBD::conectar();
        $result = FALSE;

        if ($st = mysqli_prepare($bbdd, "UPDATE usuarios SET nombre=?, apellidos=?, domicilio=?, poblacion=?, provincia=?, cp=?, telefono=? WHERE codigo=?")) {
            mysqli_stmt_bind_param($st, "sssssisi", $nombre, $apellidos, $domicilio, $poblacion, $provincia, $cp, $telefono, $codigo);
            mysqli_stmt_execute($st);

            $result = mysqli_stmt_affected_rows($st) > 0;

            AccesoBD::desconectar($bbdd);
        }

        return $result;
    }

    public static function eliminarUsuario($codigo)
    {
        $bbdd = AccesoBD::conectar();
        $result = FALSE;

        if ($st = mysqli_prepare($bbdd, "DELETE FROM usuarios WHERE codigo=?")) {
            mysqli_stmt_bind_param($st, "i", $codigo);
            mysqli_stmt_execute($st);

            $result = mysqli_stmt_affected_rows($st) > 0;

            AccesoBD::desconectar($bbdd);
        }

        return $result;
    }

    public static function comprobarEliminarUsuario($codigo)
    {
        $bbdd = AccesoBD::conectar();
        $existePedido = false;

        if ($st = mysqli_prepare($bbdd, "SELECT 1 FROM pedidos WHERE persona = ? LIMIT 1")) {
            mysqli_stmt_bind_param($st, "i", $codigo);
            mysqli_stmt_execute($st);

            $resultado = mysqli_stmt_get_result($st);
            $existePedido = mysqli_num_rows($resultado) > 0;

            mysqli_stmt_close($st);
        }

        AccesoBD::desconectar($bbdd);
        return $existePedido;
    }

    public static function obtenerDetallesTodosPedidos()
    {
        $bbdd = AccesoBD::conectar();
        $detalles = [];

        $consulta = "
        SELECT d.codigo_pedido, p.nombre, d.unidades AS cantidad, d.precio_unitario AS precio
        FROM detalle d
        JOIN productos p ON d.codigo_producto = p.codigo
    ";

        if ($resultado = mysqli_query($bbdd, $consulta)) {
            while ($fila = mysqli_fetch_assoc($resultado)) {
                $codigoPedido = $fila['codigo_pedido'];

                if (!isset($detalles[$codigoPedido])) {
                    $detalles[$codigoPedido] = [];
                }

                $detalles[$codigoPedido][] = [
                    'nombre' => $fila['nombre'],
                    'cantidad' => $fila['cantidad'],
                    'precio' => $fila['precio']
                ];
            }
        }

        AccesoBD::desconectar($bbdd);
        return $detalles;
    }

    public static function eliminarPedido($codigo)
    {
        $bbdd = AccesoBD::conectar();
        $result = FALSE;

        // Primero eliminamos los detalles del pedido
        if ($st1 = mysqli_prepare($bbdd, "DELETE d FROM detalle d JOIN pedidos p ON p.codigo = d.codigo_pedido WHERE p.codigo=? AND p.estado=4")) {
            mysqli_stmt_bind_param($st1, "i", $codigo);
            mysqli_stmt_execute($st1);
            mysqli_stmt_close($st1);

            // Luego eliminamos el pedido
            if ($st2 = mysqli_prepare($bbdd, "DELETE FROM pedidos WHERE codigo=? AND estado=4")) {
                mysqli_stmt_bind_param($st2, "i", $codigo);
                mysqli_stmt_execute($st2);

                $result = mysqli_stmt_affected_rows($st2) > 0;

                mysqli_stmt_close($st2);
            }
        }

        AccesoBD::desconectar($bbdd);
        return $result;
    }

    public static function obtenerUsuariosConPedidos()
    {
        $bbdd = AccesoBD::conectar();
        $usuarios = [];

        $sql = "SELECT DISTINCT u.usuario 
            FROM pedidos p 
            JOIN usuarios u ON p.persona = u.codigo 
            ORDER BY u.usuario";

        $resultado = mysqli_query($bbdd, $sql);

        while ($fila = mysqli_fetch_assoc($resultado)) {
            $usuarios[] = $fila['usuario'];
        }

        AccesoBD::desconectar($bbdd);
        return $usuarios;
    }

    public static function obtenerProductosConPedidos()
    {
        $bbdd = AccesoBD::conectar();
        $productos = [];

        $sql = "SELECT DISTINCT pr.nombre 
            FROM detalle d 
            JOIN productos pr ON d.codigo_producto = pr.codigo 
            ORDER BY pr.nombre";

        $resultado = mysqli_query($bbdd, $sql);

        while ($fila = mysqli_fetch_assoc($resultado)) {
            $productos[] = $fila['nombre'];
        }

        AccesoBD::desconectar($bbdd);
        return $productos;
    }

    public static function obtenerPedidosFiltrados($usuario, $fecha, $fechaOp, $producto)
    {
        $bbdd = AccesoBD::conectar();
        $pedidos = [];

        $sql = "
        SELECT DISTINCT p.codigo, p.fecha, p.importe, p.estado, u.usuario AS usuario
        FROM pedidos p
        JOIN usuarios u ON p.persona = u.codigo
        JOIN detalle d ON p.codigo = d.codigo_pedido
        JOIN productos pr ON d.codigo_producto = pr.codigo
        WHERE 1=1
    ";

        $params = [];

        if (!empty($usuario)) {
            $sql .= " AND u.usuario = ?";
            $params[] = $usuario;
        }

        if (!empty($fecha)) {
            $operador = match ($fechaOp) {
                'ant' => '<',
                'dsp' => '>',
                default => '='
            };
            $sql .= " AND DATE(p.fecha) $operador ?";
            $params[] = $fecha;
        }

        if (!empty($producto)) {
            $sql .= " AND pr.nombre = ?";
            $params[] = $producto;
        }

        $stmt = mysqli_prepare($bbdd, $sql);

        if (!empty($params)) {
            $types = str_repeat('s', count($params));
            mysqli_stmt_bind_param($stmt, $types, ...$params);
        }

        mysqli_stmt_execute($stmt);
        $resultado = mysqli_stmt_get_result($stmt);

        while ($fila = mysqli_fetch_assoc($resultado)) {
            $pedidos[] = $fila;
        }

        AccesoBD::desconectar($bbdd);
        return $pedidos;
    }

    public static function obtenerListadoCategorias()
    {

        $bbdd = AccesoBD::conectar();

        $categorias = [];

        if ($resultado = mysqli_query($bbdd, "SELECT codigo, descripcion  FROM categorias LIMIT 5")) {
            while ($fila = mysqli_fetch_array($resultado)) {
                array_push($categorias, $fila);
            }

        }

        AccesoBD::desconectar($bbdd);

        return $categorias;
    }


    public static function obtenerProductosFiltrados($nombre, $descripcion)
    {
        $bbdd = AccesoBD::conectar();
        $productos = [];
        $sql = "
        SELECT DISTINCT pr.codigo, pr.nombre, pr.descripcion, pr.precio, pr.existencias, pr.imagen, pr.categoria, c.descripcion AS descripcion
        FROM productos pr
        JOIN categorias c ON pr.categoria = c.codigo
        WHERE 1=1
    ";

        $params = [];

        if (!empty($nombre)) {
            $sql .= " AND pr.nombre = ?";
            $params[] = $nombre;
        }


        if (!empty($descripcion)) {
            $sql .= " AND c.descripcion = ?";
            $params[] = $descripcion;
        }

        $stmt = mysqli_prepare($bbdd, $sql);

        if (!empty($params)) {
            $types = str_repeat('s', count($params));
            mysqli_stmt_bind_param($stmt, $types, ...$params);
        }

        mysqli_stmt_execute($stmt);
        $resultado = mysqli_stmt_get_result($stmt);

        while ($fila = mysqli_fetch_assoc($resultado)) {
            $productos[] = $fila;
        }

        AccesoBD::desconectar($bbdd);
        return $productos;
    }

    public static function actualizarEstadoUsuario($codigo, $admin, $activo)
    {
        $bbdd = AccesoBD::conectar();
        $result = FALSE;

        if ($st = mysqli_prepare($bbdd, "UPDATE usuarios SET admin=?, activo=? WHERE codigo=?")) {
            mysqli_stmt_bind_param($st, "iii", $admin, $activo, $codigo);
            mysqli_stmt_execute($st);

            $result = mysqli_stmt_affected_rows($st) > 0;

            AccesoBD::desconectar($bbdd);
        }

        return $result;
    }


}
?>