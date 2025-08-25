<?php
namespace App\Controllers;  
use App\Models\EquipoModel; 

class EquipoController extends BaseController
{
    public function index(): string
    {
        $equipo = new EquipoModel();
        $datos['equipos'] = $equipo->findAll();
        return view('equipos', $datos);
    }

    // eliminar equipo
    public function eliminar($id)
    {
        $equipo = new EquipoModel();
        $equipo->delete($id);
        return redirect()->to(base_url('equipos'));
    }

    // agregar equipo 
    public function agregarEquipo()
    {
        $equipo = new EquipoModel();
        $datos = [
            'no_serie'     => $this->request->getPost('txt_no_serie'),
            'marca_id'     => $this->request->getPost('txt_marca_id'),
            'descripcion'  => $this->request->getPost('txt_descripcion'),
            'fecha_compra' => $this->request->getPost('txt_fecha_compra'),
            'precio'       => $this->request->getPost('txt_precio'),
            'tipo_equipo'  => $this->request->getPost('txt_tipo_equipo'),
            'empleado_id'  => $this->request->getPost('txt_empleado_id')
        ];

        $equipo->insert($datos);
        return $this->index();
    }

    // buscar equipo por ID para modificar
    public function buscar($id)
    {
        $equipo = new EquipoModel();
        $datos['datos'] = $equipo->where(['equipo_id' => $id])->first();
        return view('form_modificar_equipo', $datos);
    }

    // editar equipo
    public function editar()
    {
        $equipo = new EquipoModel();
        $datos = [
            'equipo_id'    => $this->request->getPost('txt_equipo_id'),
            'no_serie'     => $this->request->getPost('txt_no_serie'),
            'marca_id'     => $this->request->getPost('txt_marca_id'),
            'descripcion'  => $this->request->getPost('txt_descripcion'),
            'fecha_compra' => $this->request->getPost('txt_fecha_compra'),
            'precio'       => $this->request->getPost('txt_precio'),
            'tipo_equipo'  => $this->request->getPost('txt_tipo_equipo'),
            'empleado_id'  => $this->request->getPost('txt_empleado_id')
        ];

        $equipo->update($datos['equipo_id'], $datos);
        return $this->index();
    }
}
