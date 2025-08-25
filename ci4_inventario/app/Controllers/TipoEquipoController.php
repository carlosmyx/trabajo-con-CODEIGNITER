<?php

namespace App\Controllers;

use App\Models\TipoEquipoModel;

class TipoEquipoController extends BaseController
{
    public function index(): string
    {
        $tipo = new TipoEquipoModel();
        $datos['datos'] = $tipo->findAll();
        return view('tipo_equipo', $datos);
    }

    // Eliminar tipo de equipo
    public function eliminar($id)
    {
        $tipo = new TipoEquipoModel();
        $tipo->delete($id);
        return redirect()->to(base_url('tipo_equipo'));
    }

    // Agregar tipo de equipo
    public function agregarTipoEquipo()
{
    $tipo = new TipoEquipoModel();
    $datos = [
        'tipo_id' => $this->request->getPost('txt_tipo_id'),
        'nombre'  => $this->request->getPost('txt_nombre')
    ];
    $tipo->insert($datos);
    return redirect()->to(base_url('tipo_equipo'));
}


    // Buscar tipo de equipo por ID
    public function buscar($id)
    {
        $tipo = new TipoEquipoModel();
        $datos['datos'] = $tipo->where('tipo_id', $id)->first();
        return view('form_modificar_tipo_equipo', $datos);
    }

    // Editar tipo de equipo
    public function editar()
    {
        $tipo = new TipoEquipoModel();
        $datos = [
            'tipo_id' => $this->request->getPost('txt_tipo_id'),
            'nombre' => $this->request->getPost('txt_nombre')
        ];
        $tipo->update($datos['tipo_id'], $datos);
        return redirect()->to(base_url('tipo_equipo'));
    }
}
