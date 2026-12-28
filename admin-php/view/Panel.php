<?php require_once __DIR__ . '/escape.php'; ?>
<html lang="es">
<head>
    <title>SubUrban - Panel de Administración</title>
    <link rel="icon" type="image/ico" href="../img/favicon.ico" sizes="64x64">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
    <mi-cabecera></mi-cabecera>
    <mi-menu></mi-menu>

    <div class="container mt-5">
        <div class="row">
            <div class="col-md-8 offset-md-2 text-center">
                <h2>Bienvenido al Panel de Administración</h2>
                <p class="lead">Desde aquí, puedes gestionar los pedidos, productos y usuarios de SubUrban.</p>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-4 offset-md-2">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Gestión de Pedidos</h5>
                        <p class="card-text">Visualiza, edita y gestiona todos los pedidos.</p>
                        <a href="../control/ListarPedidos.php" class="btn btn-primary">Ir a Pedidos</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Gestión de Productos</h5>
                        <p class="card-text">Añade, edita y elimina productos del catálogo.</p>
                        <a href="../control/ListarProductos.php" class="btn btn-primary">Ir a Productos</a>
                    </div>
                </div>
            </div>
        </div>

           <div class="row mt-4">
            <div class="col-md-8 offset-md-2">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Gestión de Usuarios</h5>
                        <p class="card-text">Administra los usuarios registrados.</p>
                        <a href="../control/ListarUsuarios.php" class="btn btn-primary">Ir a Usuarios</a>
                    </div>
                </div>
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