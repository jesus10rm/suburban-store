<?php require_once __DIR__ . '/escape.php'; ?>
<html>

<head>
    <title>Zona Administraci&oacute;n - Pedidos</title>
    <link rel="icon" type="image/ico" href="../img/favicon.ico" sizes="64x64">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="../css/styles.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>
    <mi-cabecera></mi-cabecera>
    <mi-menu></mi-menu>
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <?php if (isset($_GET['estado']) && $_GET['estado'] === 'ok') { ?>
                    <div id="alertEstadoOK" class="alert alert-success alert-dismissible fade show" role="alert">
                        Los cambios del pedido se han guardado correctamente.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                    </div>
                <?php } ?>
                <?php if (isset($_GET['estado']) && $_GET['estado'] === 'del') { ?>
                    <div id="alertEstadoOK" class="alert alert-danger alert-dismissible fade show" role="alert">
                        El pedido se eliminó correctamente.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                    </div>
                <?php } ?>
                <h2>Pedidos</h2>
                <form method="GET" action="../control/ListarPedidos.php" class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label for="usuario" class="form-label">Usuario</label>
                        <select class="form-select select2" name="usuario" id="usuario">
                            <option value="">Todos</option>
                            <?php if (!empty($_REQUEST['usuarios-disponibles'])): ?>
                                <?php foreach ($_REQUEST['usuarios-disponibles'] as $nombre): ?>
                                    <option value="<?= e($nombre) ?>" <?= isset($_GET['usuario']) && $_GET['usuario'] == $nombre ? 'selected' : '' ?>><?= e($nombre) ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label for="producto" class="form-label">Producto</label>
                        <select class="form-select select2" name="producto" id="producto">
                            <option value="">Todos</option>
                            <?php if (!empty($_REQUEST['productos-disponibles'])): ?>
                                <?php foreach ($_REQUEST['productos-disponibles'] as $nombre): ?>
                                    <option value="<?= e($nombre) ?>" <?= isset($_GET['producto']) && $_GET['producto'] == $nombre ? 'selected' : '' ?>><?= e($nombre) ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Fecha</label>
                        <div class="input-group">
                            <select name="fecha_op" class="form-select">
                                <option value="ant" <?= ($_GET['fecha_op'] ?? '') == 'ant' ? 'selected' : '' ?>>Antes de
                                </option>
                                <option value="eq" <?= ($_GET['fecha_op'] ?? '') == 'eq' ? 'selected' : '' ?>>Exactamente
                                </option>
                                <option value="dsp" <?= ($_GET['fecha_op'] ?? '') == 'dsp' ? 'selected' : '' ?>>Después de
                                </option>
                            </select>
                            <input type="date" class="form-control" name="fecha" value="<?= e($_GET['fecha'] ?? '') ?>">
                        </div>
                    </div>

                    <div class="col-md-12 text-end">
                        <button type="submit" class="btn btn-primary">Filtrar</button>
                        <a href="../control/ListarPedidos.php" class="btn btn-secondary">Limpiar</a>
                    </div>
                </form>


                <table id="tablaPedidos" class="table">
                    <thead>
                        <tr>
                            <th>Pedido #</th>
                            <th>Ordenante</th>
                            <th>Fecha</th>
                            <th>Importe</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                            <th>Detalles</th>
                        </tr>
                    </thead>
                    <tbody>

                        <?php

                        $pedidos = $_REQUEST['listado-pedidos'];

                        foreach ($pedidos as $pedido) {

                            switch ($pedido['estado']) {
                                case '1':
                                    $estadoBadge = '<span class="badge bg-warning text-dark">Pendiente</span>';
                                    break;
                                case '2':
                                    $estadoBadge = '<span class="badge bg-info text-dark">Enviado</span>';
                                    break;
                                case '3':
                                    $estadoBadge = '<span class="badge bg-success">Completado</span>';
                                    break;
                                case '4':
                                    $estadoBadge = '<span class="badge bg-danger">Cancelado</span>';
                                    break;
                            }

                            ?>
                            <tr>
                                <td><?php echo e($pedido['codigo']) ?></td>
                                <td><?php echo e($pedido['usuario']) ?></td>
                                <td><?php echo date('d/m/Y', strtotime($pedido['fecha'])) ?></td>
                                <td><?php echo number_format($pedido['importe'], 0, '', '.') ?> €</td>
                                <td><?php echo $estadoBadge ?></td>
                                <td>
                                    <select class="form-select form-select-sm cambiar-estado"
                                        data-codigo="<?php echo e($pedido['codigo']) ?>">
                                        <option value="1" <?php if ($pedido['estado'] == '1')
                                            echo 'selected' ?>>Pendiente</option>
                                            <option value="2" <?php if ($pedido['estado'] == '2')
                                            echo 'selected' ?>>
                                                Enviado</option>
                                            <option value="3" <?php if ($pedido['estado'] == '3')
                                            echo 'selected' ?>>Completado</option>
                                            <option value="4" <?php if ($pedido['estado'] == '4')
                                            echo 'selected' ?>>Cancelado</option>
                                        </select>
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                            data-bs-target="#PedidoModal<?php echo e($pedido['codigo']) ?>">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                            class="bi bi-eye" viewBox="0 0 16 16">
                                            <path
                                                d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8M1.173 8a13 13 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5s3.879 1.168 5.168 2.457A13 13 0 0 1 14.828 8q-.086.13-.195.288c-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5s-3.879-1.168-5.168-2.457A13 13 0 0 1 1.172 8z" />
                                            <path
                                                d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5M4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0" />
                                        </svg>
                                    </button>
                                </td>
                            </tr>
                            <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php foreach ($pedidos as $pedido) {

        $codigo = $pedido['codigo'];
        $detallesPedido = $detallesPorPedido[$codigo] ?? [];

        ?>
        <div class="modal fade" id="PedidoModal<?php echo e($pedido['codigo']) ?>" tabindex="-1"
            aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Detalles del pedido <?php echo e($pedido['codigo']) ?></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12">
                                <h5>Artículos del pedido</h5>
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Artículo</th>
                                            <th>Cantidad</th>
                                            <th>Precio</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($detallesPedido as $articulo) { ?>
                                            <tr>
                                                <td><?php echo e($articulo['nombre']) ?></td>
                                                <td><?php echo e($articulo['cantidad']) ?></td>
                                                <td><?php echo number_format($articulo['precio'], 0, '', '.') ?> €</td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <?php if ($pedido['estado'] == 4) { ?>
                            <button type="button" class="btn btn-danger" data-bs-toggle="modal"
                                data-bs-target="#confirmarEliminarModal<?php echo e($pedido['codigo']) ?>">
                                Eliminar
                            </button>
                        <?php } else { ?>
                            <button type="button" class="btn btn-danger eliminar-pedido" disabled
                                data-codigo="<?php echo e($pedido['codigo']) ?>">Eliminar</button>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="confirmarEliminarModal<?php echo e($pedido['codigo']) ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <form action="../control/eliminarPedido.php" method="POST">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Confirmar eliminación</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                        </div>
                        <div class="modal-body">
                            <p>¿Estás seguro de que deseas eliminar el pedido
                                <strong>#<?php echo e($pedido['codigo']) ?></strong>?
                            </p>
                        </div>
                        <div class="modal-footer">
                            <input type="hidden" name="codigo" value="<?php echo e($pedido['codigo']) ?>">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-danger">Eliminar</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    <?php } ?>
    <mi-pie></mi-pie>

    <script src="../js/mis-etiquetas.js"></script>
    <script src="../js/scripts.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="../js/tablas.js"></script>

</body>

</html>