<?php require_once __DIR__ . '/escape.php'; ?>
<html lang="es">

<head>
    <title>SubUrban - Iniciar Sesión</title>
    <link rel="icon" type="image/ico" href="../img/favicon.ico" sizes="64x64">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="../css/styles.css">
</head>

<body>
    <?php
    if (isset($_REQUEST['msg'])) {
        ?>
        <div style="text-align: center; color: red">
            <?php echo e($_REQUEST['msg']) ?>
        </div>
        <?php
    }
    if (isset($_REQUEST['a_usuario'])) {
        $a_usuario = $_REQUEST['a_usuario'];
    } else {
        $a_usuario = '';
    }
    ?>
    <mi-cabecera></mi-cabecera>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <h2>Bienvenido al panel de administración</h2>
                <h4>Por favor, inicia sesión para continuar.</h4>
                <br>

                 
                <form name="" method="POST" action="../control/Login.php" autocomplete="off">
                    <div class="mb-3">
                        <label for="username" class="form-label">Usuario</label>
                        <input type="text" class="form-control" id="username" name="p_usuario"
                            value="<?php echo e($a_usuario) ?>" autocomplete="off" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Contraseña</label>
                        <input type="password" class="form-control" id="password" name="p_clave" autocomplete="off"
                            required>
                    </div>
                    <button type="submit" value="Entrar" class="btn btn-primary">Iniciar Sesión</button>
                </form>
            </div>
        </div>
    </div>
    <mi-pie></mi-pie>
    <script src="../js/mis-etiquetas.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
</body>

</html>