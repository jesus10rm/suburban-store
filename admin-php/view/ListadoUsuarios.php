<?php require_once __DIR__ . '/escape.php'; ?>
<html>

<head>
    <title>Zona Administraci&oacute;n - Usuarios</title>
    <link rel="icon" type="image/ico" href="../img/favicon.ico" sizes="64x64">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <link rel="stylesheet" href="../css/styles.css">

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
                        Los cambios del usuario se han guardado correctamente.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                    </div>
                <?php } ?>
                <?php if (isset($_GET['estado']) && $_GET['estado'] === 'del') { ?>
                    <div id="alertEstadoOK" class="alert alert-danger alert-dismissible fade show" role="alert">
                        El usuario se eliminó correctamente.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                    </div>
                <?php } ?>
                <h2>Gestión de Usuarios</h2>
            </div>
            <table id="tablaUsuarios" class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre de Usuario</th>
                        <th>Admin</th>
                        <th>Activo</th>
                        <th>Cambiar Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>

                    <?php
                    $usuarios = $_REQUEST['listado-usuarios'];


                    foreach ($usuarios as $usuario) {
                        ?>
                        <tr>
                            <td><?php echo e($usuario['codigo']) ?></td>
                            <td><?php echo e($usuario['usuario']) ?></td>
                            <td><?php
                            if ($usuario['admin'] == 1) { ?>
                                    <span class="badge bg-success">Sí</span>
                                <?php } else { ?>
                                    <span class="badge bg-danger">No</span>
                                <?php } ?>
                            </td>
                            <td><?php
                            if ($usuario['activo'] == 1) { ?>
                                    <span class="badge bg-success">Sí</span>
                                <?php } else { ?>
                                    <span class="badge bg-danger">No</span>
                                <?php } ?>
                            </td>
                            <td>
                                <button type="button" class="btn btn-warning" data-bs-toggle="modal"
                                    data-bs-target="#estadoUsuarioModal<?php echo e($usuario['codigo']) ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                        class="bi bi-toggles" viewBox="0 0 16 16">
                                        <path
                                            d="M4.5 9a3.5 3.5 0 1 0 0 7h7a3.5 3.5 0 1 0 0-7zm7 6a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5m-7-14a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5m2.45 0A3.5 3.5 0 0 1 8 3.5 3.5 3.5 0 0 1 6.95 6h4.55a2.5 2.5 0 0 0 0-5zM4.5 0h7a3.5 3.5 0 1 1 0 7h-7a3.5 3.5 0 1 1 0-7" />
                                    </svg>
                                </button>
                            </td>

                            <td>
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                    data-bs-target="#usuarioModal<?php echo e($usuario['codigo']) ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                        class="bi bi-gear-wide-connected" viewBox="0 0 16 16">
                                        <path
                                            d="M7.068.727c.243-.97 1.62-.97 1.864 0l.071.286a.96.96 0 0 0 1.622.434l.205-.211c.695-.719 1.888-.03 1.613.931l-.08.284a.96.96 0 0 0 1.187 1.187l.283-.081c.96-.275 1.65.918.931 1.613l-.211.205a.96.96 0 0 0 .434 1.622l.286.071c.97.243.97 1.62 0 1.864l-.286.071a.96.96 0 0 0-.434 1.622l.211.205c.719.695.03 1.888-.931 1.613l-.284-.08a.96.96 0 0 0-1.187 1.187l.081.283c.275.96-.918 1.65-1.613.931l-.205-.211a.96.96 0 0 0-1.622.434l-.071.286c-.243.97-1.62.97-1.864 0l-.071-.286a.96.96 0 0 0-1.622-.434l-.205.211c-.695.719-1.888.03-1.613-.931l.08-.284a.96.96 0 0 0-1.186-1.187l-.284.081c-.96.275-1.65-.918-.931-1.613l.211-.205a.96.96 0 0 0-.434-1.622l-.286-.071c-.97-.243-.97-1.62 0-1.864l.286-.071a.96.96 0 0 0 .434-1.622l-.211-.205c-.719-.695-.03-1.888.931-1.613l.284.08a.96.96 0 0 0 1.187-1.186l-.081-.284c-.275-.96.918-1.65 1.613-.931l.205.211a.96.96 0 0 0 1.622-.434zM12.973 8.5H8.25l-2.834 3.779A4.998 4.998 0 0 0 12.973 8.5m0-1a4.998 4.998 0 0 0-7.557-3.779l2.834 3.78zM5.048 3.967l-.087.065zm-.431.355A4.98 4.98 0 0 0 3.002 8c0 1.455.622 2.765 1.615 3.678L7.375 8zm.344 7.646.087.065z" />
                                    </svg>
                                </button>
                                <button type="button" class="btn btn-danger" data-bs-toggle="modal"
                                    data-bs-target="#eliminarUsuarioModal<?php echo e($usuario['codigo']) ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                        class="bi bi-trash-fill" viewBox="0 0 16 16">
                                        <path
                                            d="M2.5 1a1 1 0 0 0-1 1v1a1 1 0 0 0 1 1H3v9a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V4h.5a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1H10a1 1 0 0 0-1-1H7a1 1 0 0 0-1 1zm3 4a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 .5-.5M8 5a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7A.5.5 0 0 1 8 5m3 .5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 1 0" />
                                    </svg>
                                </button>
                            </td>
                        </tr>
                        <?php

                    }
                    ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="5" class="text-end"><strong>Total de usuarios:</strong></td>
                        <td><?php echo is_array($usuarios) ? count($usuarios) : 0 ?></td>

                    </tr>
                </tfoot>

            </table>
        </div>
    </div>
    </div>
    <?php foreach ($usuarios as $usuario) {
        $url = "../control/actualizarUsuario.php?codigo=" . $usuario['codigo']; ?>
        <div class="modal fade" id="usuarioModal<?php echo e($usuario['codigo']) ?>" tabindex="-1"
            aria-labelledby="usuarioModalLabel<?php echo e($usuario['codigo']) ?>" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="usuarioModalLabel<?php echo e($usuario['codigo']) ?>">Editar usuario
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body">
                        <form action="<?php echo $url ?>" method="POST">
                            <div class="mb-3">
                                <label class="form-label">Usuario</label>
                                <input type="text" class="form-control" name="usuario" readonly
                                    value="<?php echo e($usuario['usuario']) ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nombre</label>
                                <input type="text" class="form-control" name="nombre" required
                                    value="<?php echo e($usuario['nombre']) ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Apellidos</label>
                                <input type="text" class="form-control" name="apellidos" required
                                    value="<?php echo e($usuario['apellidos']) ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Domicilio</label>
                                <input type="text" class="form-control" name="domicilio" required
                                    value="<?php echo e($usuario['domicilio']) ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Poblacion</label>
                                <input type="text" class="form-control" name="poblacion" required
                                    value="<?php echo e($usuario['poblacion']) ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Provincia</label>
                                <input type="text" class="form-control" name="provincia" required
                                    value="<?php echo e($usuario['provincia']) ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Código Postal</label>
                                <input type="text" class="form-control" name="cp" required
                                    value="<?php echo e($usuario['cp']) ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Teléfono</label>
                                <input type="text" class="form-control" name="telefono" required
                                    value="<?php echo e($usuario['telefono']) ?>">
                            </div>
                            <input type="hidden" name="codigo" value="<?php echo e($usuario['codigo']) ?>">
                            <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="eliminarUsuarioModal<?php echo e($usuario['codigo']) ?>" tabindex="-1"
            aria-labelledby="eliminarUsuarioModalLabel<?php echo e($usuario['codigo']) ?>" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form method="POST" action="../control/eliminarUsuario.php">
                        <div class="modal-header">
                            <h5 class="modal-title" id="eliminarusuarioModalLabel<?php echo e($usuario['codigo']) ?>">
                                Eliminar usuario</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                        </div>
                        <div class="modal-body">
                            ¿Estás seguro de que deseas eliminar a <strong><?php echo e($usuario['usuario']) ?></strong>?
                            <input type="hidden" name="codigo" value="<?php echo e($usuario['codigo']) ?>">
                        </div>
                        <?php
                        if (AccesoBD::comprobarEliminarUsuario($usuario['codigo'])) { ?>
                            <div class="alert alert-danger" role="alert">
                                No se puede eliminar el usuario porque tiene pedidos asociados.
                            </div>
                        <?php } else { ?>
                            <div class="alert alert-warning" role="alert">
                                Este usuario no tiene pedidos asociados. Puedes eliminarlo.
                            </div>
                        <?php } ?>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <?php if (AccesoBD::comprobarEliminarUsuario($usuario['codigo'])) { ?>
                                <button type="button" class="btn btn-danger" disabled>Eliminar</button>
                            <?php } else { ?>
                                <button type="submit" class="btn btn-danger">Eliminar</button>
                            <?php } ?>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="modal fade" id="estadoUsuarioModal<?php echo e($usuario['codigo']) ?>" tabindex="-1"
            aria-labelledby="estadoUsuarioModalLabel<?php echo e($usuario['codigo']) ?>" aria-hidden="true">
            <div class="modal-dialog">
                <form action="../control/cambiarEstadoUsuario.php" method="POST" class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="estadoUsuarioModalLabel<?php echo e($usuario['codigo']) ?>">
                            Cambiar estado del usuario <?php echo e($usuario['usuario']) ?>
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="codigo" value="<?php echo e($usuario['codigo']) ?>">
                        <div class="mb-3">
                            <label class="form-label">Estado de administrador</label>
                            <select name="admin" class="form-select">
                                <option value="1" <?php echo $usuario['admin'] == 1 ? 'selected' : '' ?>>Sí</option>
                                <option value="0" <?php echo $usuario['admin'] == 0 ? 'selected' : '' ?>>No</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Estado de actividad</label>
                            <select name="activo" class="form-select">
                                <option value="1" <?php echo $usuario['activo'] == 1 ? 'selected' : '' ?>>Activo</option>
                                <option value="0" <?php echo $usuario['activo'] == 0 ? 'selected' : '' ?>>Inactivo</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Guardar cambios</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    </div>
                </form>
            </div>
        </div>

    <?php } ?>
    <mi-pie></mi-pie>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="../js/mis-etiquetas.js"></script>
    <script src="../js/scripts.js"></script>
    <script src="../js/tablas.js"></script>

</body>

</html>