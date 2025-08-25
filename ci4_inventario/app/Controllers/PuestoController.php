<?php

namespace App\Controllers;
use App\Models\PuestoModel;

class PuestoController extends BaseController
{
    public function index(): string
    {
        $puesto = new PuestoModel();
        $datos['datos'] = $puesto->findAll();
        return view('puestos', $datos);
    }

    // Eliminar puesto
    public function eliminar($id)
    {
        $puesto = new PuestoModel();
        $puesto->delete($id);
        return redirect()->route('puestos');
    }

    // Agregar puesto
    public function agregarPuesto()
    {
        $puesto = new PuestoModel();
        $datos = [
            'puesto_id' => $this->request->getPost('txt_puesto_id'), 
            'puesto' => $this->request->getPost('txt_puesto')
        ];
        $puesto->insert($datos);
        return redirect()->route('puestos');
    }

    // Buscar puesto por ID
    public function buscar($id)
    {
        $puesto = new PuestoModel();
        $datos['datos'] = $puesto->where(['puesto_id' => $id])->first();
        return view('form_modificar_puesto', $datos);
    }

    // Editar puesto
    public function editar()
    {
        $puesto = new PuestoModel();
        $datos = [
            'puesto_id' => $this->request->getPost('txt_puesto_id'),
            'puesto' => $this->request->getPost('txt_puesto')
        ];
        $puesto->update($datos['puesto_id'], $datos);
        return redirect()->route('puestos');
    }
}