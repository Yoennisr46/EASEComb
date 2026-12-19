<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\usuarioModel;
use App\Models\rolModel;
use App\Models\auditoriaModel;

class getAutenticar extends Controller
{
    // ============================================================
    // PANTALLA DE LOGIN
    // ============================================================
    public function login()
    {
        // Si ya está autenticado, redirigir al dashboard
        if (session('authenticated')) {
            return redirect()->to(base_url());
        }
        return view('autenticar/mostrar');
    }

    // ============================================================
    // PROCESAR LOGIN
    // ============================================================
    public function acceder()
    {
        $validacion = [
            'username' => 'required',
            'password' => 'required',
        ];

        if (!$this->validate($validacion)) {
            return redirect()->back()
                             ->withInput()
                             ->with('login_error', true);
        }

        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');

        $usuarioModel = new usuarioModel();
        $usuario      = $usuarioModel->autenticar($username, $password);

        if (is_null($usuario)) {
            return redirect()->back()
                             ->withInput()
                             ->with('login_error', true);
        }

        if ((int) $usuario['activo'] !== 1) {
            return redirect()->back()
                             ->withInput()
                             ->with('login_error', 'Usuario inactivo. Contacte al administrador.');
        }

        // Guardar en sesión con TODAS las claves que el resto del sistema espera
        session()->set([
            'id'            => (int) $usuario['id_usuario'],
            'usuario'       => $usuario['nombre_usuario'],
            'name'          => $usuario['nombre_usuario'],
            'apellido'      => '',
            'foto'          => (($fotos = glob(FCPATH . 'img/personas/usuario_' . (int)$usuario['id_usuario'] . '.*')) ? basename($fotos[0]) : 'muestra.png'),
            'id_ueb'        => $usuario['id_ueb'],
            'nombre_ueb'    => $usuario['nombre_ueb'] ?? null,
            'id_rol'        => (int) $usuario['id_rol'],
            'nombre_rol'    => $usuario['nombre_rol'] ?? null,
            'rol'           => (string) $usuario['nivel_permiso'],
            'authenticated' => true,
        ]);

        // Auditoría
        (new auditoriaModel())->registrar(
            (int) $usuario['id_usuario'],
            'LOGIN',
            'usuario',
            ['username' => $usuario['nombre_usuario']]
        );

        return redirect()->to(base_url())
                         ->with('mensaje', 'Sesión iniciada correctamente.');
    }

    // ============================================================
    // CONFIRMACIÓN DE LOGOUT
    // ============================================================
    public function logout_confirm()
    {
        $datos = $this->cargarLayout();
        return view('autenticar/logout', $datos);
    }

    // ============================================================
    // CERRAR SESIÓN
    // ============================================================
    public function logout()
    {
        if (session('authenticated')) {
            (new auditoriaModel())->registrar(
                (int) session('id'),
                'LOGOUT',
                'usuario',
                ['username' => session('usuario')]
            );
        }

        // Eliminar solo las claves de autenticación, no toda la sesión,
        // para que funcione el flashdata del mensaje de confirmación.
        session()->remove([
            'authenticated',
            'id',
            'usuario',
            'name',
            'apellido',
            'foto',
            'id_ueb',
            'nombre_ueb',
            'id_rol',
            'nombre_rol',
            'rol',
        ]);
        session()->regenerate();

        return redirect()->to(base_url('login'))
                         ->with('mensaje', 'Sesión cerrada correctamente.');
    }

    // ============================================================
    // HELPER PRIVADO: composición del layout — AHORA DEVUELVE EL ARRAY
    // ============================================================
    private function cargarLayout(): array
    {
        $headDataTables['head_data_tables'] = view('head_data_tables');

        $datos = [];
        $datos['head']            = view('1_head', $headDataTables);
        $datos['body']            = view('2_body');
        $datos['topmenu']         = view('3_topmenu');
        $datos['left_menu']       = view('4_left_menu');
        $datos['control_sidebar'] = view('control_sidebar');
        $datos['footer']          = view('footer');
        $datos['fin']             = view('fin');

        $scriptsDataTables['scripts_data_tables']          = view('scripts_data_tables');
        $scriptsDataTables['scripts_data_tables_function'] = view('scripts_data_tables_function');
        $datos['scripts'] = view('scripts', $scriptsDataTables);

        return $datos;
    }
}