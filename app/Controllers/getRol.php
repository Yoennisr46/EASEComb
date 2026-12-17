<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\rolModel;

class getRol extends Controller
{
    public function tabla_rol_mostrar()
    {
        $headDataTables['head_data_tables'] = view('head_data_tables');
        $datos['head'] = view('1_head',$headDataTables) ;
        $datos['body'] = view('2_body') ;
        $datos['topmenu'] = view('3_topmenu') ;
        $datos['left_menu'] = view('4_left_menu') ;
        $datos['control_sidebar'] = view('control_sidebar') ;
        $datos['content_wrapper'] = view('content_wrapper') ;
        $datos['footer'] = view('footer') ;
        $datos['fin'] = view('fin') ;
        $scriptsDataTables['scripts_data_tables'] = view('scripts_data_tables');
        $scriptsDataTables['scripts_data_tables_function'] = view('rol/scripts_data_tables_function');
        $datos['scripts'] = view('scripts',$scriptsDataTables) ;

        $rol = new rolModel();
        $listado_roles = $rol->orderBy('nombre', 'ASC')->findAll();
        $datos['roles'] = $listado_roles;

        return view('rol/mostrar', $datos);
    }
    
    public function tabla_rol_insertar()
    {
        $headDataTables['head_data_tables'] = view('head_data_tables');
        $datos['head'] = view('1_head',$headDataTables) ;
        $datos['body'] = view('2_body') ;
        $datos['topmenu'] = view('3_topmenu') ;
        $datos['left_menu'] = view('4_left_menu') ;
        $datos['control_sidebar'] = view('control_sidebar') ;
        $datos['content_wrapper'] = view('content_wrapper') ;
        $datos['footer'] = view('footer') ;
        $datos['fin'] = view('fin') ;
        $scriptsDataTables['scripts_data_tables'] = view('scripts_data_tables');
        $scriptsDataTables['scripts_data_tables_function'] = view('scripts_data_tables_function');
        $datos['scripts'] = view('scripts',$scriptsDataTables) ;

        $rol = new rolModel();
        $listado_rol = $rol->orderBy('nombre', 'ASC')->findAll();
        $datos['rol'] = $listado_rol;

        return view('rol/insertar', $datos);
    }

    public function tabla_rol_guardar()
    {
        $validacion = [
            'nombre' => 'required|min_length[2]|max_length[20]',
            'descripcion' => 'required|min_length[2]|max_length[50]',
            'rol' => 'required|max_length[11]',
        ];

        if (!$this->validate($validacion))
            {
                return redirect()->back()->withInput()->with('errors',$this->validator->getErrors());
            }
        
        $nombre = $this->request->getPost('nombre');
        $descripcion = $this->request->getPost('descripcion');        
        $rol = $this->request->getPost('rol');

        $insertarRol = new rolModel();
        $insertarRol->insert([
            'nombre' => $nombre,
            'descripcion' => $descripcion,
            'nivel_permiso' => $rol,
        ]);
        return redirect()->to('rol_mostrar');
    }

    public function tabla_rol_eliminar_confirm($id=null)
    {
        $headDataTables['head_data_tables'] = view('head_data_tables');
        $datos['head'] = view('1_head',$headDataTables) ;
        $datos['body'] = view('2_body') ;
        $datos['topmenu'] = view('3_topmenu') ;
        $datos['left_menu'] = view('4_left_menu') ;
        $datos['control_sidebar'] = view('control_sidebar') ;
        $datos['content_wrapper'] = view('content_wrapper') ;
        $datos['footer'] = view('footer') ;
        $datos['fin'] = view('fin') ;
        $scriptsDataTables['scripts_data_tables'] = view('scripts_data_tables');
        $scriptsDataTables['scripts_data_tables_function'] = view('scripts_data_tables_function');
        $datos['scripts'] = view('scripts',$scriptsDataTables) ;

        $rol = new rolModel();
        $rolEliminar = $rol->where('idrol',$id)->first();
        $listado_rol = $rol->orderBy('nombre', 'ASC')->findAll();
        $datos['rol'] = $listado_rol;
        $datos['id'] = $id;
        $datos['Eliminar'] = $rolEliminar;

        return view('rol/eliminar', $datos);
    }

    public function tabla_rol_eliminar($id = null)
        {
            $rol = new rolModel();
            $rolData = $rol->find($id);

            if ($rolData) {
                // Eliminar el registro de la base de datos
                $rol->delete($id);
        
                // Redirigir con mensaje de éxito
                return redirect()->to('rol_mostrar')->with('mensaje', 'Rol eliminado correctamente');
            } 
        }

public function tabla_rol_editar($id=null)
    {
        $rol = new rolModel();
        $rolEditar = $rol->where('idrol',$id)->first();
        $datos['id']=$id;

        if ($rolEditar != []){
            $datos['rol'] = $rolEditar;
        }else{
            $datos['error_msg'] = true;
            $datos['rol'] = [];
        }

        $headDataTables['head_data_tables'] = view('head_data_tables');
        $datos['head'] = view('1_head',$headDataTables) ;
        $datos['body'] = view('2_body') ;
        $datos['topmenu'] = view('3_topmenu') ;
        $datos['left_menu'] = view('4_left_menu') ;
        $datos['control_sidebar'] = view('control_sidebar') ;
        $datos['content_wrapper'] = view('content_wrapper') ;
        $datos['footer'] = view('footer') ;
        $datos['fin'] = view('fin') ;
        $scriptsDataTables['scripts_data_tables'] = view('scripts_data_tables');
        $scriptsDataTables['scripts_data_tables_function'] = view('scripts_data_tables_function');
        $datos['scripts'] = view('scripts',$scriptsDataTables) ;

        return view('rol/editar', $datos);
    }

    
    public function tabla_rol_actualizar($id=null)
    {
        $validacion = [
            'nombre' => 'required|min_length[2]|max_length[20]',
            'descripcion' => 'required|min_length[2]|max_length[50]',
            'nivel_permiso' => 'required',
        ];

        if (!$this->validate($validacion))
            {
                return redirect()->back()->withInput()->with('errors',$this->validator->getErrors());
            }
        
        $nombre = $this->request->getPost('nombre');
        $descripcion = $this->request->getPost('descripcion');        
        $rol = $this->request->getPost('nivel_permiso');    

                $data = [
                'nombre' => $nombre,
                'descripcion' => $descripcion,
                'nivel_permiso' => $rol,
            ];

        $actualizarRol = new rolModel();
        $actualizarRol->update($id,$data);

        return redirect()->to('rol_mostrar')->with('mensaje', 'Rol actualizado correctamente');
    }
    
}
