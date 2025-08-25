<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marcas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body>
    <div class="container">
        <div class="row">
            <div class="col">
                <h1>Marcas</h1>
                <!-- Botón para abrir el modal de agregar puesto -->
                <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal"
                    data-bs-target="#modalAgregarMarca">
                    Agregar nueva Marca
                </button>
                <!-- Modal -->
                <div class="modal fade" id="modalAgregarMarca" tabindex="-1" aria-labelledby="modalAgregarMarcaLabel"
                    aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="modalAgregarMarcaLabel">Agregar nueva marca</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Cerrar"></button>
                            </div>
                            <div class="modal-body">
                                <form action="agregar_marca" method="post">
                                    <label for="txt_marca_id" class="form-label">Id Marca</label>
                                    <input type="number" name="txt_marca_id" id="txt_marca_id" class="form-control">

                                    <label for="txt_marca" class="form-label">Nombre de la marca</label>
                                    <input type="text" name="txt_marca" id="txt_marca" class="form-control">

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
                            <th>Marca Id</th>
                            <th>Marca</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($datos as $marca) { ?>
                        <tr>
                            <td><?php echo($marca['marca_id'])?></td>
                            <td><?php echo($marca['marca'])?></td>

                            <td>
                                <a href="<?= base_url('eliminar_marca/').$marca['marca_id']; ?>" class="btn btn-danger">
                                    <i class="bi bi-trash-fill"></i>
                                </a>
                                <a href="<?= base_url('buscar_marca/').$marca['marca_id']; ?>" class="btn btn-info">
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