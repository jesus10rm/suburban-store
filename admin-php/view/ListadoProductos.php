<?php require_once __DIR__ . '/escape.php'; ?>
<html lang="es">

<head>
    <title>Zona Administración - Productos</title>
    <link rel="icon" type="image/ico" href="../img/favicon.ico" sizes="64x64">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="../css/styles.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>
    <?php

    $por_pagina = 6;
    $total = count($productos);
    $pagina = isset($_GET['pagina']) ? intval($_GET['pagina']) : 1;
    $inicio = ($pagina - 1) * $por_pagina;
    $productos_pag = array_slice($productos, $inicio, $por_pagina);
    ?>

    <mi-cabecera></mi-cabecera>
    <mi-menu></mi-menu>

    <div class="container mt-5">
        <div class="row">
            <div class="col-12 text-center mb-4">
                <h2>Nuestros Productos</h2>
                <?php if (isset($_GET['estado']) && $_GET['estado'] === 'ok') { ?>
                    <div id="alertEstadoOK" class="alert alert-success alert-dismissible fade show" role="alert">
                        Los cambios del producto se han guardado correctamente.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                    </div>
                <?php } ?>
                <?php if (isset($_GET['estado']) && $_GET['estado'] === 'del') { ?>
                    <div id="alertEstadoOK" class="alert alert-danger alert-dismissible fade show" role="alert">
                        El producto se eliminó correctamente.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                    </div>
                <?php } ?>
                <?php if (isset($_GET['estado']) && $_GET['estado'] === 'add') { ?>
                    <div id="alertEstadoOK" class="alert alert-warning alert-dismissible fade show" role="alert">
                        El producto se añadió correctamente.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                    </div>
                <?php } ?>
                <form method="GET" action="../control/ListarProductos.php" class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label for="usuario" class="form-label">Nombre Producto</label>
                        <select class="form-select select2" name="nombre" id="nombre">
                            <option value="">Todos</option>
                            <?php foreach ($productos as $producto): ?>
                                <option value="<?= e($producto['nombre']) ?>" <?= (isset($_GET['nombre']) && $_GET['nombre'] === $producto['nombre']) ? 'selected' : '' ?>>
                                    <?= e($producto['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label for="producto" class="form-label">Producto</label>
                        <select class="form-select select2" name="descripcion" id="categoria">
                            <option value="">Todos</option>
                            <?php foreach ($categorias as $categoria): ?>
                                <option value="<?= e($categoria['descripcion']) ?>" <?= (isset($_GET['descripcion']) && $_GET['descripcion'] == $categoria['descripcion']) ? 'selected' : '' ?>>
                                    <?= e($categoria['descripcion']) ?>
                                </option>

                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-12 text-end">
                        <button type="submit" class="btn btn-primary">Filtrar</button>
                        <a href="../control/ListarProductos.php" class="btn btn-secondary">Limpiar</a>
                    </div>
                </form>
            </div>
        </div>
        <div class="row">
            <?php
            foreach ($productos_pag as $producto) { ?>
                <div class="col-md-4 mb-4">
                    <div class="card producto">
                        <img src="<?php echo e(preg_match('#^https?://#', $producto['imagen']) ? $producto['imagen'] : '../' . $producto['imagen']) ?>" class="card-img-top" alt="Imagen del producto"
                            style="height: 200px; object-fit: cover;">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo e($producto['nombre']) ?></h5>
                            <p class="card-text"><?php echo e($producto['descripcion']) ?></p>
                            <p class="card-text"><strong>Precio:</strong>
                                <?php
                                $precio = $producto['precio'];
                                echo fmod($precio, 1) !== 0.0
                                    ? number_format($precio, 2, ',', '.') . ' €'
                                    : number_format($precio, 0, '', '.') . ' €';
                                ?>

                            </p>
                            <p class="card-text"><strong>Stock:</strong> <?php echo e($producto['existencias']) ?></p>
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                data-bs-target="#productoModal<?php echo e($producto['codigo']) ?>">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                    class="bi bi-gear-wide-connected" viewBox="0 0 16 16">
                                    <path
                                        d="M7.068.727c.243-.97 1.62-.97 1.864 0l.071.286a.96.96 0 0 0 1.622.434l.205-.211c.695-.719 1.888-.03 1.613.931l-.08.284a.96.96 0 0 0 1.187 1.187l.283-.081c.96-.275 1.65.918.931 1.613l-.211.205a.96.96 0 0 0 .434 1.622l.286.071c.97.243.97 1.62 0 1.864l-.286.071a.96.96 0 0 0-.434 1.622l.211.205c.719.695.03 1.888-.931 1.613l-.284-.08a.96.96 0 0 0-1.187 1.187l.081.283c.275.96-.918 1.65-1.613.931l-.205-.211a.96.96 0 0 0-1.622.434l-.071.286c-.243.97-1.62.97-1.864 0l-.071-.286a.96.96 0 0 0-1.622-.434l-.205.211c-.695.719-1.888.03-1.613-.931l.08-.284a.96.96 0 0 0-1.186-1.187l-.284.081c-.96.275-1.65-.918-.931-1.613l.211-.205a.96.96 0 0 0-.434-1.622l-.286-.071c-.97-.243-.97-1.62 0-1.864l.286-.071a.96.96 0 0 0 .434-1.622l-.211-.205c-.719-.695-.03-1.888.931-1.613l.284.08a.96.96 0 0 0 1.187-1.186l-.081-.284c-.275-.96.918-1.65 1.613-.931l.205.211a.96.96 0 0 0 1.622-.434zM12.973 8.5H8.25l-2.834 3.779A4.998 4.998 0 0 0 12.973 8.5m0-1a4.998 4.998 0 0 0-7.557-3.779l2.834 3.78zM5.048 3.967l-.087.065zm-.431.355A4.98 4.98 0 0 0 3.002 8c0 1.455.622 2.765 1.615 3.678L7.375 8zm.344 7.646.087.065z" />
                                </svg>
                            </button>
                            <button type="button" class="btn btn-danger" data-bs-toggle="modal"
                                data-bs-target="#eliminarProductoModal<?php echo e($producto['codigo']) ?>">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                    class="bi bi-trash-fill" viewBox="0 0 16 16">
                                    <path
                                        d="M2.5 1a1 1 0 0 0-1 1v1a1 1 0 0 0 1 1H3v9a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V4h.5a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1H10a1 1 0 0 0-1-1H7a1 1 0 0 0-1 1zm3 4a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 .5-.5M8 5a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7A.5.5 0 0 1 8 5m3 .5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 1 0" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>

        <div class="text-center mt-4">
            <nav>
                <ul class="pagination justify-content-center">
                    <?php for ($i = 1; $i <= ceil($total / $por_pagina); $i++) { ?>
                        <li class="page-item <?php if ($i == $pagina)
                            echo 'active'; ?>">
                            <a class="page-link" href="?pagina=<?php echo $i; ?>"><?php echo $i; ?></a>
                        </li>
                    <?php } ?>
                </ul>
            </nav>
        </div>


        <div class="text-center mt-5">
            <h2>Agregar Producto</h2>
            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#agregarProductoModal">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                    class="bi bi-plus-square-fill" viewBox="0 0 16 16">
                    <path
                        d="M2 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2zm6.5 4.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3a.5.5 0 0 1 1 0" />
                </svg>
            </button>
        </div>
    </div>

    <?php foreach ($productos_pag as $producto) {
        $url = "../control/actualizarProducto.php?codigo=" . $producto['codigo']; ?>
        <div class="modal fade" id="productoModal<?php echo e($producto['codigo']) ?>" tabindex="-1"
            aria-labelledby="productoModalLabel<?php echo e($producto['codigo']) ?>" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="productoModalLabel<?php echo e($producto['codigo']) ?>">Editar Producto
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body">
                        <form action="<?php echo $url ?>" method="POST">
                            <div class="mb-3">
                                <label class="form-label">Nombre</label>
                                <input type="text" class="form-control" name="nombre"
                                    value="<?php echo e($producto['nombre']) ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Descripción</label>
                                <textarea class="form-control" name="descripcion"
                                    rows="3"><?php echo e($producto['descripcion']) ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Precio</label>
                                <input type="text" class="form-control precio-formateado" name="precio" value="<?php
                                $precio = $producto['precio'];
                                echo fmod($precio, 1) !== 0.0
                                    ? number_format($precio, 2, ',', '.') . ' €'
                                    : number_format($precio, 0, '', '.') . ' €';
                                ?>">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Categoría</label>
                                <select class="form-select" name="categoria">
                                    <option value="1" <?php if ($producto['categoria'] == 1)
                                        echo 'selected'; ?>>COUPE
                                    </option>
                                    <option value="2" <?php if ($producto['categoria'] == 2)
                                        echo 'selected'; ?>>SUV</option>
                                    <option value="3" <?php if ($producto['categoria'] == 3)
                                        echo 'selected'; ?>>DEPORTIVO
                                    </option>
                                    <option value="4" <?php if ($producto['categoria'] == 4)
                                        echo 'selected'; ?>>SUPER
                                        DEPORTIVO</option>
                                    <option value="5" <?php if ($producto['categoria'] == 5)
                                        echo 'selected'; ?>>MOTO</option>
                                </select>

                            </div>
                            <div class="mb-3">
                                <label class="form-label">Stock</label>
                                <input type="number" class="form-control" name="existencias" min="0" step="1"
                                    value="<?php echo e($producto['existencias']) ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">URL Imagen</label>
                                <input type="text" class="form-control" name="imagen"
                                    value="<?php echo e($producto['imagen']) ?>">
                            </div>
                            <input type="hidden" name="codigo" value="<?php echo e($producto['codigo']) ?>">
                            <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="agregarProductoModal" tabindex="-1" aria-labelledby="agregarProductoModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="agregarProductoModalLabel">Agregar Producto</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form id="formularioAgregarProducto" method="POST" action="../control/agregarProducto.php">
                            <div class="mb-3">
                                <label for="agregarNombreProducto" class="form-label">Nombre del Producto</label>
                                <input type="text" class="form-control" id="agregarNombreProducto" name="nombre"
                                    placeholder="Nombre del producto" required>
                            </div>
                            <div class="mb-3">
                                <label for="agregarDescripcion" class="form-label">Descripción</label>
                                <textarea class="form-control" id="agregarDescripcion" rows="3" name="descripcion"
                                    placeholder="Descripción del producto" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="agregarPrecio" class="form-label">Precio</label>
                                <input type="text" name="precio" class="form-control precio-formateado" id="agregarPrecio"
                                    name="precio" placeholder="Precio del producto" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Categoría</label>
                                <select class="form-select" name="categoria" required>
                                    <option value="" hidden selected>Seleccionar Categoría</option>
                                    <option value="1">COUPE</option>
                                    <option value="2">SUV</option>
                                    <option value="3">DEPORTIVO</option>
                                    <option value="4">SUPER DEPORTIVO</option>
                                    <option value="5">MOTO</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Stock</label>
                                <input type="number" class="form-control" name="existencias" min="0" step="1" value="0">
                            </div>
                            <div class="mb-3">
                                <label for="agregarImagen" class="form-label">URL de la Imagen</label>
                                <input type="text" class="form-control" id="agregarImagen" name="imagen"
                                    placeholder="URL de la imagen" required>
                            </div>
                            <button type="submit" class="btn btn-primary">Agregar Producto</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="eliminarProductoModal<?php echo e($producto['codigo']) ?>" tabindex="-1"
            aria-labelledby="eliminarProductoModalLabel<?php echo e($producto['codigo']) ?>" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form method="POST" action="../control/eliminarProducto.php">
                        <div class="modal-header">
                            <h5 class="modal-title" id="eliminarProductoModalLabel<?php echo e($producto['codigo']) ?>">
                                Eliminar Producto</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                        </div>
                        <div class="modal-body">
                            ¿Estás seguro de que deseas eliminar <strong><?php echo e($producto['nombre']) ?></strong>?
                            <input type="hidden" name="codigo" value="<?php echo e($producto['codigo']) ?>">
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-danger">Eliminar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    <?php } ?>

    <mi-pie></mi-pie>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="../js/mis-etiquetas.js"></script>
    <script src="../js/scripts.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
</body>

</html>