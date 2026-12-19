<?php

namespace App\Controllers;

use App\Models\choferModel;
use App\Models\uebModel;
use App\Models\auditoriaModel;
use CodeIgniter\Controller;

class getChofer extends Controller
{
    // ============================================================
    // LISTADO
    // ============================================================
    public function tabla_chofer_mostrar()
    {
        $datos = $this->cargarLayout();

        $choferModel = new choferModel();
        // Usamos el método getConUeb() que ya definiste en el modelo
        $datos['choferes'] = $choferModel->getConUeb();

        return view('chofer/mostrar', $datos);
    }

    // ============================================================
    // FORMULARIO DE INSERCIÓN
    // ============================================================
    public function tabla_chofer_insertar()
    {
        $datos = $this->cargarLayout();

        $uebModel     = new uebModel();
        $datos['ueb'] = $uebModel->getActivas();

        return view('chofer/insertar', $datos);
    }

    // ============================================================
    // GUARDAR
    // ============================================================
    public function tabla_chofer_guardar()
    {
        $validacion = [
            'nombre_completo'    => 'required|min_length[3]|max_length[150]',
            'carnet_identidad'   => 'required|regex_match[/^[0-9]{11}$/]|is_unique[chofer.carnet_identidad]',
            'licencia_conduccion'=> 'permit_empty|max_length[30]',
            'id_ueb'             => 'permit_empty|integer|is_not_unique[ueb.id_ueb]',
            'activo'             => 'permit_empty|in_list[0,1]',
        ];

        if (!$this->validate($validacion)) {
            return redirect()->back()
                             ->withInput()
                             ->with('errors', $this->validator->getErrors());
        }

        $datosInsert = [
            'nombre_completo'    => $this->request->getPost('nombre_completo'),
            'carnet_identidad'   => $this->request->getPost('carnet_identidad'),
            'licencia_conduccion'=> $this->request->getPost('licencia_conduccion') ?: null,
            'id_ueb'             => $this->request->getPost('id_ueb') ?: null,
            'activo'             => (int) ($this->request->getPost('activo') ?? 1),
        ];

        $choferModel = new choferModel();
        $idInsertado = $choferModel->insert($datosInsert);

        if (!$idInsertado) {
            return redirect()->back()
                             ->withInput()
                             ->with('errors', $choferModel->errors());
        }

        (new auditoriaModel())->registrar(
            (int) session('id'),
            'INSERT',
            'chofer',
            ['id' => $idInsertado, 'carnet' => $datosInsert['carnet_identidad']]
        );

        return redirect()->to('chofer_mostrar')
                         ->with('mensaje', 'Chofer registrado correctamente.');
    }

    // ============================================================
    // FORMULARIO DE EDICIÓN
    // ============================================================
    public function tabla_chofer_editar($id = null)
    {
        $choferModel = new choferModel();
        $chofer      = $choferModel->find($id);

        if (!$chofer) {
            return redirect()->to('chofer_mostrar')
                             ->with('error', 'El chofer no existe.');
        }

        $datos = $this->cargarLayout();

        $uebModel     = new uebModel();
        $datos['id']     = $id;
        $datos['chofer'] = $chofer;
        $datos['ueb']    = $uebModel->getActivas();

        return view('chofer/editar', $datos);
    }

    // ============================================================
    // ACTUALIZAR
    // ============================================================
    public function tabla_chofer_actualizar($id = null)
    {
        $choferModel = new choferModel();
        $chofer      = $choferModel->find($id);

        if (!$chofer) {
            return redirect()->to('chofer_mostrar')
                             ->with('error', 'El chofer no existe.');
        }

        $validacion = [
            'nombre_completo'    => 'required|min_length[3]|max_length[150]',
            'carnet_identidad'   => "required|regex_match[/^[0-9]{11}$/]|is_unique[chofer.carnet_identidad,id_chofer,{$id}]",
            'licencia_conduccion'=> 'permit_empty|max_length[30]',
            'id_ueb'             => 'permit_empty|integer|is_not_unique[ueb.id_ueb]',
            'activo'             => 'permit_empty|in_list[0,1]',
        ];

        if (!$this->validate($validacion)) {
            return redirect()->back()
                             ->withInput()
                             ->with('errors', $this->validator->getErrors());
        }

        $datosUpdate = [
            'nombre_completo'    => $this->request->getPost('nombre_completo'),
            'carnet_identidad'   => $this->request->getPost('carnet_identidad'),
            'licencia_conduccion'=> $this->request->getPost('licencia_conduccion') ?: null,
            'id_ueb'             => $this->request->getPost('id_ueb') ?: null,
            'activo'             => (int) ($this->request->getPost('activo') ?? 1),
        ];

        $choferModel->update($id, $datosUpdate);

        (new auditoriaModel())->registrar(
            (int) session('id'),
            'UPDATE',
            'chofer',
            ['id' => $id, 'antes' => $chofer, 'despues' => $datosUpdate]
        );

        return redirect()->to('chofer_mostrar')
                         ->with('mensaje', 'Chofer actualizado correctamente.');
    }

    // ============================================================
    // CONFIRMACIÓN DE BAJA
    // ============================================================
    public function tabla_chofer_eliminar_confirm($id = null)
    {
        $choferModel = new choferModel();
        $chofer      = $choferModel->select('chofer.*, ueb.nombre_ueb')
                                   ->join('ueb', 'ueb.id_ueb = chofer.id_ueb', 'left')
                                   ->where('chofer.id_chofer', $id)
                                   ->first();

        if (!$chofer) {
            return redirect()->to('chofer_mostrar')
                             ->with('error', 'El chofer no existe.');
        }

        // Verificar si el chofer tiene viajes abiertos (sin fecha_llegada)
        $db = \Config\Database::connect();
        $viajesAbiertos = $db->table('viaje')
                             ->where('id_chofer', $id)
                             ->where('fecha_llegada', null)
                             ->countAllResults();

        $datos = $this->cargarLayout();

        $datos['id']             = $id;
        $datos['chofer']         = $chofer;
        $datos['viajesAbiertos'] = $viajesAbiertos;
        $datos['movimientosAsociados'] = $movimientosAsociados;

        return view('chofer/eliminar', $datos);
    }

    // ============================================================
    // ELIMINACIÓN FÍSICA (se bloquea si existen referencias históricas)
    public function tabla_chofer_eliminar($id = null)
    {
        $choferModel = new choferModel();
        $chofer = $choferModel->find($id);
        if (!$chofer) {
            return redirect()->to('chofer_mostrar')->with('error', 'El chofer no existe.');
        }

        $db = \\Config\\Database::connect();
        $viajes = $db->table('viaje')->where('id_chofer', $id)->countAllResults();
        $movimientos = $db->table('movimiento_combustible')->where('id_chofer', $id)->countAllResults();

        if ($viajes > 0 || $movimientos > 0) {
            return redirect()->to('chofer_mostrar')->with('error',
                "No se puede eliminar: el chofer conserva {$viajes} viaje(s) y {$movimientos} movimiento(s) asociados. Se preserva el historial.");
        }

        if (!$choferModel->delete($id)) {
            return redirect()->to('chofer_mostrar')->with('error', 'No fue posible eliminar el chofer.');
        }

        (new auditoriaModel())->registrar((int) session('id'), 'DELETE', 'chofer', [
            'id' => $id, 'carnet' => $chofer['carnet_identidad'],
        ]);

        return redirect()->to('chofer_mostrar')->with('mensaje', 'Chofer eliminado correctamente.');
    }

    // ============================================================
    // HELPER: Carga el layout y devuelve el array $datos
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
        $scriptsDataTables['scripts_data_tables_function'] = view('chofer/scripts_data_tables_function');
        $datos['scripts'] = view('scripts', $scriptsDataTables);

        return $datos;
    }
}