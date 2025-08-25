
<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Empleados</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
  </head>
  <body>
    <!-- Modal -->
<div class="modal fade" id="modalAgregarEmpleado" tabindex="-1" aria-labelledby="modalAgregarEmpleadoLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalAgregarEmpleadoLabel">Agregar nuevo empleado</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <form action="<?= base_url('agregar_empleado')?>" method="post">
          <label for="txt_id" class="form-label">Id</label>
          <input type="number" name="txt_id" id="txt_id" class="form-control">

          <label for="txt_nombre" class="form-label">Nombre</label>
          <input type="text" name="txt_nombre" id="txt_nombre" class="form-control">

          <label for="txt_apellido" class="form-label">Apellido</label>
          <input type="text" name="txt_apellido" id="txt_apellido" class="form-control">

          <label for="txt_telefono" class="form-label">Teléfono</label>
          <input type="number" name="txt_telefono" id="txt_telefono" class="form-control">

          <label for="txt_puesto_id" class="form-label">Puesto Id</label>
          <input type="number" name="txt_puesto_id" id="txt_puesto_id" class="form-control">

          <label for="txt_fecha" class="form-label">Fecha Nacimiento</label>
          <input type="date" name="txt_fecha" id="txt_fecha" class="form-control">

          <button type="submit" class="btn btn-dark mt-3">Guardar</button>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>
    <div class="container">
    <div class="row">
        <div class="col">
            <h1>Empleados</h1>
            <!-- Botón para abrir el modal -->
            <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalAgregarEmpleado">
                Agregar nuevo empleado
            </button>
            <table class="table">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>Teléfono</th>
                        <th>Puesto Id</th>
                        <th>Fecha Nacimiento</th>
                        <th>Acciones</th>
                    </tr>
                    
                </thead>
                <tbody>
                <?php
                    foreach ($datos as $empleado) {  
                ?>
                     <tr>
        <td><?php echo($empleado['empleado_id'])?></td>
        <td><?=$empleado['nombre'];?></td>
        <td><?=$empleado['apellido'];?></td>
        <td><?=$empleado['telefono'];?></td>
        <td><?=$empleado['puesto_id'];?></td>
        <td><?=$empleado['fecha_nacimiento'];?></td>
        <td>
             <a href="<?php echo base_url('eliminar_empleado/').$empleado['empleado_id']; ?>" class="btn btn-danger">
                <i class="bi bi-trash-fill"></i> 
            </a>
            <a href="buscar_empleado/<?= $empleado['empleado_id']; ?>" class="btn btn-info">
                <i class="bi bi-pencil-fill"></i> 
            </a>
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
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
  </body>
</html>