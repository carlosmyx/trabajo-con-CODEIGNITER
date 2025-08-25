<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Usuarios</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body>
    <div class="container">
        <div class="row">
            <div class="col">
                <h1>Usuarios</h1>
                <!-- Botón para abrir el modal de agregar un Rol -->
                <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal"
                    data-bs-target="#modalAgregarUsuario">
                    Agregar nuevo Usuario
                </button>
                <!-- Modal -->
                <div class="modal fade" id="modalAgregarUsuario" tabindex="-1"
                    aria-labelledby="modalAgregarUsuarioLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="modalAgregarUsuarioLabel">Agregar nuevo Usuario</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Cerrar"></button>
                            </div>
                            <div class="modal-body">
                                <form action="agregar_usuario" method="post">
                                    <label for="txt_usuario_id" class="form-label">Usuario Id </label>
                                    <input type="number" name="txt_usuario_id" id="txt_usuario_id" class="form-control">

                                    <label for="txt_usuario" class="form-label">Usuario</label>
                                    <input type="text" name="txt_usuario" id="txt_usuario" class="form-control">

                                    <label for="txt_email" class="form-label">Email</label>
                                    <input type="text" name="txt_email" id="txt_email" class="form-control">

                                    <label for="txt_password" class="form-label">Contraseña</label>
                                    <input type="text" name="txt_password" id="txt_password" class="form-control">

                                    <label for="txt_estado" class="form-label">Estado</label>
                                    <input type="text" name="txt_estado" id="txt_estado" class="form-control">

                                    <label for="txt_rol_id" class="form-label">Rol Id</label>
                                    <input type="text" name="txt_rol_id" id="txt_rol_id" class="form-control">

                                    <button type="submit" class="btn btn-dark mt-3">Guardar</button>
                                </form>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                            </div>
                        </div>
                    </div>
                </div>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Usuario Id</th>
                            <th>Usuario</th>
                            <th>Email</th>
                            <th>Contraseña</th>
                            <th>Estado</th>
                            <th>Rol Id</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($datos as $rol) { ?>
                        <tr>
                            <td><?php echo($rol['usuario'])?></td>
                            <td><?php echo($rol['email'])?></td>
                            <td><?php echo($rol['password'])?></td>
                            <td><?php echo($rol['estado'])?></td>
                            <td><?php echo($rol['rol_id'])?></td>
                            <td>
                                <a href="<?= base_url('eliminar_usuario/').$rol['usuario_id']; ?>"
                                    class="btn btn-danger">
                                    <i class="bi bi-trash-fill"></i>
                                </a>
                                <a href="<?= base_url('buscar_usuario/').$rol['usuario_id']; ?>" class="btn btn-info">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous">
    </script>
</body>

</html>