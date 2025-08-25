<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
  </head>
  <body>
    <h1>Modificar Usuario</h1>

    <div class="container">
      <div class="row">
        <div class="col-4 offset-4">
          <h1>Editar usuario</h1>
          <form action="<?= base_url('editar_usuario')?>" method="post">

            <label for="txt_usuario_id" class="form-label">Id</label>
            <input type="number" name="txt_usuario_id" id="txt_usuario_id" class="form-control" value="<?= $datos['usuario_id']; ?>" readonly>

            <label for="txt_usuario" class="form-label">Usuario</label>
            <input type="text" name="txt_usuario" id="txt_usuario" class="form-control" value="<?= $datos['usuario']; ?>">

            <label for="txt_email" class="form-label">Email</label>
            <input type="text" name="txt_email" id="txt_email" class="form-control" value="<?= $datos['email']; ?>">

            <label for="txt_password" class="form-label">Contraseña</label>
            <input type="text" name="txt_password" id="txt_password" class="form-control" value="<?= $datos['password']; ?>">

            <label for="txt_estado" class="form-label">Estado</label>
            <input type="number" name="txt_estado" id="txt_estado" class="form-control" value="<?= $datos['estado']; ?>">

            <label for="txt_rol_id" class="form-label">Rol Id</label>
            <input type="number" name="txt_rol_id" id="txt_rol_id" class="form-control" value="<?= $datos['rol_id']; ?>">

            <button type="submit" class="btn btn-dark mt-3">Guardar</button>
          </form>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
  </body>
</html>
