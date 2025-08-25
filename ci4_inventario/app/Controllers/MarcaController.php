<?php

namespace App\Controllers;

use App\Models\PuestoModel;
use App\Models\MarcaModel; 

class MarcaController extends BaseController
{
    public function index(): string
    {
        $marca = new MarcaModel();
        $datos['datos'] = $marca->findAll();
        return view('marcas', $datos);
    }

    // Eliminar marca
    public function eliminar($id)
    {
        $marca = new MarcaModel();
        $marca->delete($id);
        return redirect()->to(base_url('marcas')); 
    }

    // Agregar marca
    public function agregarMarca()
    {
        $marca = new MarcaModel();
        $datos = [
            'marca_id' => $this->request->getPost('txt_marca_id'), 
            'marca' => $this->request->getPost('txt_marca')
        ];
        $marca->insert($datos);
        return redirect()->to(base_url('marcas')); 
    }

    // Buscar marca por ID
    public function buscar($id)
    {
        $marca = new MarcaModel();
        $datos['datos'] = $marca->where(['marca_id' => $id])->first();
        return view('form_modificar_marca', $datos);
    }

    // Editar marca
    public function editar()
    {
        $marca = new MarcaModel();
        $datos = [
            'marca_id' => $this->request->getPost('txt_marca_id'),
            'marca' => $this->request->getPost('txt_marca')
        ];
        $marca->update($datos['marca_id'], $datos);
        return redirect()->to(base_url('marcas')); 
    }
}