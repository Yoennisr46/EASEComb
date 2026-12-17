<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\tiqueModel;
use App\Models\categoriaPersonaModel;
use App\Models\personaModel;
use App\Models\rolModel;

class getPerfil extends Controller
{
    public function tabla_perfil_mostrar($id=null)
    {
        $persona = new personaModel();
        $listado_Personas = $persona->orderBy('nombre', 'ASC')->findAll();
        $datos['persona'] = $listado_Personas;

      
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
            

        $tique = new tiqueModel();
        $listado_tique = $tique->orderBy('numero', 'ASC')->findAll();
        $datos['tique'] = $listado_tique;

        $rol = new rolModel();
        $listado_rol = $rol->orderBy('nombre', 'ASC')->findAll();
        $datos['rol'] = $listado_rol;

          $categoriaPersona = new categoriaPersonaModel();
        $listado_categoriaPersonas = $categoriaPersona->orderBy('tipo', 'ASC')->findAll();
        $datos['categoriaPersona'] = $listado_categoriaPersonas;

        return view('perfil/mostrar', $datos);
    }

public function tabla_perfil_editar($id=null)
    {
        $persona = new personaModel();
        $listado_Personas = $persona->orderBy('nombre', 'ASC')->findAll();
        $datos['persona'] = $listado_Personas;

        $tique = new tiqueModel();
        $listado_tique = $tique->orderBy('numero', 'ASC')->findAll();
        $datos['tique'] = $listado_tique;

        $persona = new personaModel();
        $personaEditar = $persona->where('idpersona',$id)->first();
        $datos['id']=$id;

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

        return view('perfil/editar', $datos);
    }
    
    public function tabla_perfil_actualizar($id=null)
    {
        $persona = new PersonaModel();
        $personaEditar = $persona->where('idpersona',$id)->first();

        $currentFoto = $personaEditar['foto'];
        
        $foto = $this->request->getFile('foto');
        $nombre = $this->request->getPost('nombre');
        $apellidos = $this->request->getPost('apellidos');        
        $email = $this->request->getPost('email');
        $direccion = $this->request->getPost('direccion');
        $telefono = $this->request->getPost('telefono');
        $password = $this->request->getPost('contrasenna');
        $confirmPassword = $this->request->getPost('confirm_contrasenna');
        $passwordOk = [];

        if(!empty($password)){
            $passwordOk = password_hash($password, PASSWORD_DEFAULT);
        }

        $validacion = [
            'foto' => [
                'rules'=>[
                    'if_exist',
                    'mime_in[foto,image/jpg,image/jpeg,image/png,image/webp]',
                    'max_size[foto,5120]',
                ],
            ],
            'nombre' => 'required|min_length[2]|max_length[20]',
            'apellidos' => 'required|min_length[2]|max_length[50]',
            'email' => "permit_empty|max_length[150]|valid_email|is_unique[persona.email,idpersona,{$id}]",
            'direccion' => 'required' ,
            'telefono' => 'permit_empty|max_length[15]|numeric',
        ];

        if (!empty($password)){
            echo "DEBUG: Validando contraseña...<br>";
            $validacion['contrasenna'] = [
                'rules' => 'min_length[8]|max_length[255]|regex_match[/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/]',
                'errors'  => [
                    'regex_match' => 'La contraseña debe contener al menos una mayúscula, una minúscula, números y caracteres especiales'
                ]
                ];
            $validacion['confirm_contrasenna'] = 'required|matches[contrasenna]';
        }else{
            $passwordOk = $personaEditar['contrasenna'];
        }

        if ($foto->isValid() && !$foto->hasMoved()){
            $validacion['foto']='mime_in[foto,image/jpg,image/jpeg,image/png]|max_size[foto, 5120]';
        }

        if (!$this->validate($validacion)){
            return redirect()->back()->withInput()->with('errors',$this->validator->getErrors());
        }
     
        if ($foto->isValid()){
            $changeNameFoto = $foto->getRandomName();
            $foto->move('../public/img/personas/', $changeNameFoto);
            $fotoToUpdate = $changeNameFoto;

            if (!empty($personaEditar['foto']) && file_exists('../public/img/personas/' . $personaEditar['foto'])){
                unlink('../public/img/personas/'.$currentFoto);
            }
        }else {               
            $fotoToUpdate = $personaEditar['foto'];
        }

        $data = [
            'foto' => $fotoToUpdate,
            'nombre' => $nombre,
            'apellidos' => $apellidos,
            'email' => $email,
            'direccion' => $direccion,
            'telefono' => $telefono,
            'contrasenna' => $passwordOk,
        ];

        $actualizarPersona = new PersonaModel();
        $actualizarPersona->update($id,$data);


        // Guardar en sesión
        session()->set(['foto' => $data['foto']]);

        return redirect()->to('perfil_mostrar/'.$id)->with('mensaje', 'Perfil actualizado correctamente');
    }
}