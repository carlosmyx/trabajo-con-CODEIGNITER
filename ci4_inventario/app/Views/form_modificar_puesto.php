<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
  </head>
  <body>
    <h1>Modificar puesto</h1>

    <div class="container">
      <div class="row">
        <div class="col-4 offset-4">
          <h1>Editar Puesto</h1>
          <form action="<?=base_url('editar_puesto');?>" method="post">
            <label for="puesto_id" class="form-label">Id</label>
            <input type="number" name="txt_puesto_id" id="txt_puesto_id" class="form-control" value="<?= $datos['puesto_id']; ?>" readonly>

            <label for="nombre" class="form-label">puesto</label>
            <input type="text" name="txt_puesto" id="txt_puesto" class="form-control" value="<?= $datos['puesto']; ?>">

            <button type="submit" class="btn btn-primary mt-3">Guardar cambios</button>
          </form>
        </div>
      </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
  </body>
</html>
