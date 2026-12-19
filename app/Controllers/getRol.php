<?php

namespace App\Controllers;

use App\Models\rolModel;
use App\Models\auditoriaModel;
use CodeIgniter\Controller;

class getRol extends Controller
{
    private function cargarLayout(): array
    {
        $headDataTables['head_data_tables'] = view('head_data_tables');
        $scriptsDataTables['scripts_data_tables'] = view('scripts_data_tables');
        $scriptsDataTables['scripts_data_tables_function'] = view('rol/scripts_data_tables_function');

        return [
            'head' => view('1_head', $headDataTables),
            'body' => view('2_body'),
            'topmenu' => view('3_topmenu'),
            'left_menu' => view('4_left_menu'),
            'control_sidebar' => view('control_sidebar'),
            'footer' => view('footer'),
            'fin' => view('fin'),
            'scripts' => view('scripts', $scriptsDataTables),
        ];
    }

    public function tabla_rol_mostrar()
    {
        $datos = $this->cargarLayout();
        $datos['roles'] = (new rolModel())->getTodos();
        return view('rol/mostrar', $datos);
    }

    public function tabla_rol_insertar()
    {
        return view('rol/insertar', $this->cargarLayout());
    }

    public function tabla_rol_guardar()
    {
        $rules = [
            'nombre_rol' => 'required|min_length[2]|max_length[50]|is_unique[rol.nombre_rol]',
            'nivel_permiso' => 'required|integer|greater_than_equal_to[0]|less_than_equal_to[100]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new rolModel();
        $data = [
            'nombre_rol' => trim((string) $this->request->getPost('nombre_rol')),
            'nivel_permiso' => (int) $this->request->getPost('nivel_permiso'),
        ];

        if (!$model->insert($data)) {
            return redirect()->back()->withInput()->with('errors', $model->errors());
        }

        (new auditoriaModel())->registrar((int) session('id'), 'INSERT', 'rol', [
            'id' => $model->getInsertID(), 'datos' => $data,
        ]);

        return redirect()->to('rol_mostrar')->with('mensaje', 'Rol registrado correctamente.');
    }

    public function tabla_rol_editar($id = null)
    {
        $model = new rolModel();
        $rol = $model->find($id);
        if (!$rol) {
            return redirect()->to('rol_mostrar')->with('error', 'El rol no existe.');
        }

        $datos = $this->cargarLayout();
        $datos['id'] = (int) $id;
        $datos['rol'] = $rol;
        return view('rol/editar', $datos);
    }

    public function tabla_rol_actualizar($id = null)
    {
        $model = new rolModel();
        $antes = $model->find($id);
        if (!$antes) {
            return redirect()->to('rol_mostrar')->with('error', 'El rol no existe.');
        }

        $rules = [
            'nombre_rol' => "required|min_length[2]|max_length[50]|is_unique[rol.nombre_rol,id_rol,{$id}]",
            'nivel_permiso' => 'required|integer|greater_than_equal_to[0]|less_than_equal_to[100]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'nombre_rol' => trim((string) $this->request->getPost('nombre_rol')),
            'nivel_permiso' => (int) $this->request->getPost('nivel_permiso'),
        ];

        if (!$model->update($id, $data)) {
            return redirect()->back()->withInput()->with('errors', $model->errors());
        }

        (new auditoriaModel())->registrar((int) session('id'), 'UPDATE', 'rol', [
            'id' => (int) $id, 'antes' => $antes, 'despues' => $data,
        ]);

        return redirect()->to('rol_mostrar')->with('mensaje', 'Rol actualizado correctamente.');
    }

    public function tabla_rol_eliminar_confirm($id = null)
    {
        $model = new rolModel();
        $rol = $model->find($id);
        if (!$rol) {
            return redirect()->to('rol_mostrar')->with('error', 'El rol no existe.');
        }

        $usuarios = \Config\Database::connect()->table('usuario')
            ->where('id_rol', $id)->countAllResults();

        $datos = $this->cargarLayout();
        $datos['id'] = (int) $id;
        $datos['rol'] = $rol;
        $datos['usuariosAsignados'] = $usuarios;
        return view('rol/eliminar', $datos);
    }

    public function tabla_rol_eliminar($id = null)
    {
        $model = new rolModel();
        $rol = $model->find($id);
        if (!$rol) {
            return redirect()->to('rol_mostrar')->with('error', 'El rol no existe.');
        }

        $db = \Config\Database::connect();
        $usuarios = $db->table('usuario')->where('id_rol', $id)->countAllResults();
        if ($usuarios > 0) {
            return redirect()->to('rol_mostrar')->with('error',
                "No se puede eliminar el rol: está asignado a {$usuarios} usuario(s). Reasigne esos usuarios primero.");
        }

        if (!$model->delete($id)) {
            return redirect()->to('rol_mostrar')->with('error', 'No fue posible eliminar el rol.');
        }

        (new auditoriaModel())->registrar((int) session('id'), 'DELETE', 'rol', [
            'id' => (int) $id, 'nombre' => $rol['nombre_rol'],
        ]);

        return redirect()->to('rol_mostrar')->with('mensaje', 'Rol eliminado correctamente.');
    }
}
