<?php

namespace App\Controllers;
use App\Models\EmpleadoModel; 

class EmpleadoController extends BaseController
{
    public function index(): string
    {
        //crear un empleado

        $empleado = new EmpleadoModel();
        $datos['datos']=$empleado->findAll();
        return view('empleados',$datos);
    }

    //eliminar empleado

    public function eliminar($id)
    {
    $empleado = new EmpleadoModel();
    $empleado->delete($id);
    return redirect()->route('empleados');
    }


    //agregar empleado 

public function agregarEmpleado()
    {
        $empleado = new EmpleadoModel();
        $datos = [
            'empleado_id' => $this->request->getPost('txt_id'),
            'nombre' => $this->request->getPost('txt_nombre'),
            'apellido' => $this->request->getPost('txt_apellido'),
            'telefono' => $this->request->getPost('txt_telefono'),
            'puesto_id' => $this->request->getPost('txt_puesto_id'),
            'fecha_nacimiento' => $this->request->getPost('txt_fecha')
        ];
        // print_r($datos);
        $empleado->insert($datos);
        return $this->index();
    }

    
public function buscar($id)
{
    $empleado = new EmpleadoModel();
    // selecciona todos los datos de la tabla empleados
    $datos['datos'] = $empleado->where(['empleado_id' => $id])->first();
    return view('form_modificar_empleado', $datos);
}



public function editar()
{
    //actualiza los datos del empleado
    $empleado = new EmpleadoModel();
    $datos = [
        'empleado_id' => $this->request->getPost('txt_id'),
        'nombre' => $this->request->getPost('txt_nombre'),
        'apellido' => $this->request->getPost('txt_apellido'),
        'telefono' => $this->request->getPost('txt_telefono'),
        'puesto_id' => $this->request->getPost('txt_puesto_id'),
        'fecha_nacimiento' => $this->request->getPost('txt_fecha')
    ];
    //print_r($datos);
    $empleado->update($datos['empleado_id'], $datos);
    return $this->index();
}
}