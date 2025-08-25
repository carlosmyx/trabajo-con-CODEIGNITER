<?php
namespace App\Controllers;

use App\Models\RolModel; 

class RolController extends BaseController
{
    public function index()
{
    $rol = new RolModel();
    $datos['datos'] = $rol->findAll();
    return view('roles', $datos);
}
    public function eliminar($id)
    {
        $rol = new RolModel();
        $rol->delete($id);
        return redirect()->to(base_url('roles')); 
    }

    public function agregarRol()
    {
        $rol = new RolModel();
        $datos = [
            'rol_id' => $this->request->getPost('txt_rol_id'), 
            'nombre' => $this->request->getPost('txt_nombre'),
            'descripcion' => $this->request->getPost('txt_descripcion')
        ];
        $rol->insert($datos);
        return redirect()->to(base_url('roles')); 
    }

    public function buscar($id) 
    {
        $rol = new RolModel();
        $datos['datos'] = $rol->where(['rol_id' => $id])->first();
        return view('form_modificar_rol', $datos);
    }

    public function editar()
    {
        $rol = new RolModel();
        $datos = [
            'rol_id' => $this->request->getPost('txt_rol_id'),
            'nombre' => $this->request->getPost('txt_nombre'),
            'descripcion' => $this->request->getPost('txt_descripcion')
        ];
        $rol->update($datos['rol_id'], $datos);
        return redirect()->to(base_url('roles')); 
    }
}
