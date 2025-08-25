<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Modificar equipo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" />
  </head>
  <body>
    <div class="container">
      <div class="row">
        <div class="col-4 offset-4">
          <h1>Editar equipo</h1>
          <form action="<?= base_url('editar_equipo'); ?>" method="post">
            <label for="txt_equipo_id" class="form-label">EquipoId</label>
            <input type="number" name="txt_equipo_id" id="txt_equipo_id" class="form-control" value="<?= $datos['equipo_id']; ?>" readonly>

            <label for="txt_no_serie" class="form-label">Numero de serie</label>
            <input type="text" name="txt_no_serie" id="txt_no_serie" class="form-control" value="<?= $datos['no_serie']; ?>">

            <label for="txt_marca_id" class="form-label">Marca Id</label>
            <input type="number" name="txt_marca_id" id="txt_marca_id" class="form-control" value="<?= $datos['marca_id']; ?>">

            <label for="txt_descripcion" class="form-label">Descripcion</label>
            <input type="text" name="txt_descripcion" id="txt_descripcion" class="form-control" value="<?= $datos['descripcion']; ?>">

            <label for="txt_fecha_compra" class="form-label">Fecha de compra</label>
            <input type="date" name="txt_fecha_compra" id="txt_fecha_compra" class="form-control" value="<?= $datos['fecha_compra']; ?>">

            <label for="txt_precio" class="form-label">Precio</label>
            <input type="number" name="txt_precio" id="txt_precio" step="0.01" class="form-control" value="<?= $datos['precio']; ?>">

            <label for="txt_tipo_equipo" class="form-label">Tipo equipo</label>
            <input type="text" name="txt_tipo_equipo" id="txt_tipo_equipo" class="form-control" value="<?= $datos['tipo_equipo']; ?>">

            <label for="txt_empleado_id" class="form-label">Empleado Id</label>
            <input type="number" name="txt_empleado_id" id="txt_empleado_id" class="form-control" value="<?= $datos['empleado_id']; ?>">

            <button type="submit" class="btn btn-primary mt-3">Guardar cambios</button>
          </form>
        </div>
      </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
