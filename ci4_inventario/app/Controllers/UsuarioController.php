<?php

namespace App\Controllers;

use App\Models\UsuarioModel; 

class UsuarioController extends BaseController
{
    public function index(): string
    {
        $usuario = new UsuarioModel();
        $datos['datos'] = $usuario->findAll();
        return view('usuarios', $datos);
    }

    public function eliminar($id)
    {
        $usuario = new UsuarioModel();
        $usuario->delete($id);
        return redirect()->route('usuarios');
    }

    public function agregarUsuario()
    {
        $usuario = new UsuarioModel(); 
        $datos = [
            'usuario_id' => $this->request->getPost('txt_usuario_id'),
            'usuario' => $this->request->getPost('txt_usuario'),
            'email' => $this->request->getPost('txt_email'),
            'password' => $this->request->getPost('txt_password'),
            'estado' => $this->request->getPost('txt_estado'),
            'rol_id' => $this->request->getPost('txt_rol_id'),
        ];
        $usuario->insert($datos);
        return $this->index();
    }

    public function buscar($id)
    {
        $usuario = new UsuarioModel();
        $datos['datos'] = $usuario->where(['usuario_id' => $id])->first();
        return view('form_modificar_usuario', $datos);
    }

    public function editar()
    {
        $usuario = new UsuarioModel();
        $datos = [
            'usuario_id' => $this->request->getPost('txt_usuario_id'),
            'usuario' => $this->request->getPost('txt_usuario'),
            'email' => $this->request->getPost('txt_email'),
            'password' => $this->request->getPost('txt_password'),
            'estado' => $this->request->getPost('txt_estado'),
            'rol_id' => $this->request->getPost('txt_rol_id'),
        ];
        $usuario->update($datos['usuario_id'], $datos);
        return $this->index();
    }
}
