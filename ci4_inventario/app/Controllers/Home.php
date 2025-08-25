<?php

namespace App\Controllers;
use App\Models\PuestoModel;
use App\Models\EmpleadoModel;

class Home extends BaseController
{
    public function index(): string
    {
        return view('welcome_message');
    }
    public function empleados(): string
    {
        // Crear un objeto EmpleadoModel
        $empleadoModel = new EmpleadoModel();
        $datos['datos'] = $empleadoModel->findAll();
        
        // Cargar la vista con los datos de empleados
        return view('empleados', $datos);
        
    } 

    public function puestos(): string
    {
        // Crear un objeto PuestoModel
        $puestoModel = new PuestoModel();
        $datos['puestos'] = $puestoModel->findAll();
        
        // Cargar la vista con los datos de puestos
        return view('puestos', $datos);
        
    }
}




