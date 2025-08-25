<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Equipos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
  </head>
  <body>
    <!-- Modal -->
<div class="modal fade" id="modalAgregarEmpleado" tabindex="-1" aria-labelledby="modalAgregarEmpleadoLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalAgregarEmpleadoLabel">Agregar nuevo equipo</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <form action="<?= base_url('agregar_equipo')?>" method="post">
          <label for="txt_equipo_id" class="form-label">Equipo Id</label>
          <input type="number" name="txt_equipo_id" id="txt_equipo_id"    class="form-control">

          <label for="txt_no_serie'" class="form-label">Numero de serie</label>
          <input type="text" name="txt_no_serie'" id="txt_no_serie" class="form-control">

          <label for="txt_marca_id" class="form-label">Marca Id</label>
          <input type="text" name="txt_marca_id" id="txt_marca_id" class="form-control">

          <label for="txt_descripcion" class="form-label">Descripcion</label>
          <input type="number" name="txt_descripcion" id="txt_descripcion" class="form-control">

          <label for="txt_fecha_compra" class="form-label">Fecha de compra</label>
          <input type="number" name="txt_fecha_compra" id="txt_fecha_compra" class="form-control">

          <label for="txt_precio" class="form-label">Precio</label>
          <input type="date" name="txt_precio" id="txt_precio" class="form-control">

          <label for="txt_tipo_equipo" class="form-label">Tipo de Equipo</label>
          <input type="date" name="txt_tipo_equipo" id="txt_tipo_equipo" class="form-control">

          <label for="txt_empleado_id" class="form-label">Empleado Id</label>
          <input type="date" name="txt_empleado_id" id="txt_empleado_id" class="form-control">

        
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
            <h1>Equipos</h1>
            <!-- Botón para abrir el modal -->
            <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalAgregarEmpleado">
                Agregar nuevo equipo
            </button>
            <table class="table">
                <thead>
                    <tr>
                        <th>Equipo Id</th>
                        <th>Numero de serie</th>
                        <th>Marca Id</th>
                        <th>Descripcion</th>
                        <th>Fecha de compra</th>
                        <th>Precio</th>
                        <th>Tipo de equipo</th>
                        <th>Empleado Id</th>
                        <th>Acciones</th>
                    </tr>
                    
                </thead>
                <tbody>
                <?php
                    foreach ($equipos as $equipo) {  
                ?>
                     <tr>
        <td><?php echo($equipo['equipo_id'])?></td>
        <td><?=$equipo['no_serie'];?></td>
        <td><?=$equipo['marca_id'];?></td>
        <td><?=$equipo['descripcion'];?></td>
        <td><?=$equipo['fecha_compra'];?></td>
        <td><?=$equipo['precio'];?></td>
        <td><?=$equipo['tipo_equipo'];?></td>
        <td><?=$equipo['empleado_id'];?></td>
        <td>
             <a href="<?php echo base_url('eliminar_equipo/').$equipo['equipo_id']; ?>" class="btn btn-danger">
                <i class="bi bi-trash-fill"></i> 
            </a>
            <a href="buscar_equipo/<?= $equipo['equipo_id']; ?>" class="btn btn-info">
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