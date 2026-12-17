<?php

namespace App\Controllers;

use App\Models\vehiculoModel;
use App\Models\uebModel;
use App\Models\auditoriaModel;
use CodeIgniter\Controller;

class getVehiculo extends Controller
{
    // ============================================================
    // LISTADO
    // ============================================================
    public function tabla_vehiculos_mostrar()
    {
        $datos = $this->cargarLayout();

        $vehiculoModel = new vehiculoModel();
        $listado       = $vehiculoModel->getConUeb();

        $datos['vehiculos'] = $listado;

        // Conteo por estado técnico (para las tarjetas resumen del BC-1)
        $estados = ['Bueno' => 0, 'Regular' => 0, 'Malo' => 0];
        foreach ($listado as $v) {
            if (isset($estados[$v['estado_tecnico']])) {
                $estados[$v['estado_tecnico']]++;
            }
        }
        $datos['resumenEstados'] = $estados;
        $datos['totalVehiculos'] = count($listado);

        return view('vehiculo/mostrar', $datos);
    }

    // ============================================================
    // FORMULARIO DE INSERCIÓN
    // ============================================================
    public function tabla_vehiculos_insertar()
    {
        $datos = $this->cargarLayout();

        $uebModel     = new uebModel();
        $datos['ueb'] = $uebModel->getActivas();

        return view('vehiculo/insertar', $datos);
    }

    // ============================================================
    // GUARDAR
    // ============================================================
    public function tabla_vehiculos_guardar()
    {
        $validacion = [
            'chapa'            => 'required|max_length[15]|is_unique[vehiculo.chapa]',
            'tipo_combustible' => 'required|in_list[Diesel,Gasolina]',
            'norma_consumo'    => 'required|decimal|greater_than[0]',
            'unidad_norma'     => 'required|in_list[L/100km,L/h]',
            'estado_tecnico'   => 'required|in_list[Bueno,Regular,Malo]',
            'id_ueb'           => 'required|integer|is_not_unique[ueb.id_ueb]',
            'anno'             => 'permit_empty|integer|greater_than[1900]|less_than_equal_to[2100]',
            'capacidad_t'      => 'permit_empty|decimal|greater_than_equal_to[0]',
            'activo'           => 'permit_empty|in_list[0,1]',
        ];

        if (!$this->validate($validacion)) {
            return redirect()->back()
                             ->withInput()
                             ->with('errors', $this->validator->getErrors());
        }

        $datosInsert = [
            'chapa'            => $this->request->getPost('chapa'),
            'tipo_vehiculo'    => $this->request->getPost('tipo_vehiculo') ?: null,
            'capacidad_t'      => $this->request->getPost('capacidad_t')   ?: null,
            'marca'            => $this->request->getPost('marca')         ?: null,
            'modelo'           => $this->request->getPost('modelo')        ?: null,
            'anno'             => $this->request->getPost('anno')          ?: null,
            'estado_tecnico'   => $this->request->getPost('estado_tecnico'),
            'tipo_combustible' => $this->request->getPost('tipo_combustible'),
            'norma_consumo'    => $this->request->getPost('norma_consumo'),
            'unidad_norma'     => $this->request->getPost('unidad_norma'),
            'id_ueb'           => (int) $this->request->getPost('id_ueb'),
            'activo'           => (int) ($this->request->getPost('activo') ?? 1),
        ];

        $vehiculoModel = new vehiculoModel();
        $idInsertado   = $vehiculoModel->insert($datosInsert);

        if (!$idInsertado) {
            return redirect()->back()
                             ->withInput()
                             ->with('errors', $vehiculoModel->errors());
        }

        (new auditoriaModel())->registrar(
            (int) session('id'),
            'INSERT',
            'vehiculo',
            ['id' => $idInsertado, 'chapa' => $datosInsert['chapa']]
        );

        return redirect()->to('vehiculo_mostrar')
                         ->with('mensaje', 'Vehículo registrado correctamente.');
    }

    // ============================================================
    // FORMULARIO DE EDICIÓN
    // ============================================================
    public function tabla_vehiculo_editar($id = null)
    {
        $vehiculoModel = new vehiculoModel();
        $vehiculo      = $vehiculoModel->find($id);

        if (!$vehiculo) {
            return redirect()->to('vehiculo_mostrar')
                             ->with('error', 'El vehículo no existe.');
        }

        $datos = $this->cargarLayout();

        $uebModel          = new uebModel();
        $datos['id']       = $id;
        $datos['vehiculo'] = $vehiculo;
        $datos['ueb']      = $uebModel->getActivas();

        return view('vehiculo/editar', $datos);
    }

    // ============================================================
    // ACTUALIZAR
    // ============================================================
    public function tabla_vehiculo_actualizar($id = null)
    {
        $vehiculoModel = new vehiculoModel();
        $vehiculo      = $vehiculoModel->find($id);

        if (!$vehiculo) {
            return redirect()->to('vehiculo_mostrar')
                             ->with('error', 'El vehículo no existe.');
        }

        $validacion = [
            'chapa'            => "required|max_length[15]|is_unique[vehiculo.chapa,id_vehiculo,{$id}]",
            'tipo_combustible' => 'required|in_list[Diesel,Gasolina]',
            'norma_consumo'    => 'required|decimal|greater_than[0]',
            'unidad_norma'     => 'required|in_list[L/100km,L/h]',
            'estado_tecnico'   => 'required|in_list[Bueno,Regular,Malo]',
            'id_ueb'           => 'required|integer|is_not_unique[ueb.id_ueb]',
            'anno'             => 'permit_empty|integer|greater_than[1900]|less_than_equal_to[2100]',
            'capacidad_t'      => 'permit_empty|decimal|greater_than_equal_to[0]',
            'activo'           => 'permit_empty|in_list[0,1]',
        ];

        if (!$this->validate($validacion)) {
            return redirect()->back()
                             ->withInput()
                             ->with('errors', $this->validator->getErrors());
        }

        $datosUpdate = [
            'chapa'            => $this->request->getPost('chapa'),
            'tipo_vehiculo'    => $this->request->getPost('tipo_vehiculo') ?: null,
            'capacidad_t'      => $this->request->getPost('capacidad_t')   ?: null,
            'marca'            => $this->request->getPost('marca')         ?: null,
            'modelo'           => $this->request->getPost('modelo')        ?: null,
            'anno'             => $this->request->getPost('anno')          ?: null,
            'estado_tecnico'   => $this->request->getPost('estado_tecnico'),
            'tipo_combustible' => $this->request->getPost('tipo_combustible'),
            'norma_consumo'    => $this->request->getPost('norma_consumo'),
            'unidad_norma'     => $this->request->getPost('unidad_norma'),
            'id_ueb'           => (int) $this->request->getPost('id_ueb'),
            'activo'           => (int) ($this->request->getPost('activo') ?? 1),
        ];

        $vehiculoModel->update($id, $datosUpdate);

        (new auditoriaModel())->registrar(
            (int) session('id'),
            'UPDATE',
            'vehiculo',
            ['id' => $id, 'antes' => $vehiculo, 'despues' => $datosUpdate]
        );

        return redirect()->to('vehiculo_mostrar')
                         ->with('mensaje', 'Vehículo actualizado correctamente.');
    }

    // ============================================================
    // CONFIRMACIÓN DE BAJA (pantalla intermedia)
    // ============================================================
    public function tabla_vehiculo_eliminar_confirm($id = null)
    {
        $vehiculoModel = new vehiculoModel();
        $vehiculo      = $vehiculoModel->select('vehiculo.*, ueb.nombre_ueb')
                                       ->join('ueb', 'ueb.id_ueb = vehiculo.id_ueb', 'left')
                                       ->where('vehiculo.id_vehiculo', $id)
                                       ->first();

        if (!$vehiculo) {
            return redirect()->to('vehiculo_mostrar')
                             ->with('error', 'El vehículo no existe.');
        }

        $db = \Config\Database::connect();
        $tarjetasActivas = $db->table('tarjeta')
                              ->where('id_vehiculo', $id)
                              ->where('estado', 'ACTIVA')
                              ->countAllResults();
        $viajesAbiertos  = $db->table('viaje')
                              ->where('id_vehiculo', $id)
                              ->where('fecha_llegada', null)
                              ->countAllResults();

        $datos = $this->cargarLayout();

        $datos['id']              = $id;
        $datos['vehiculo']        = $vehiculo;
        $datos['tarjetasActivas'] = $tarjetasActivas;
        $datos['viajesAbiertos']  = $viajesAbiertos;

        return view('vehiculo/eliminar', $datos);
    }

    // ============================================================
    // BAJA LÓGICA (activo = 0)
    // ============================================================
    public function tabla_vehiculo_eliminar($id = null)
    {
        $vehiculoModel = new vehiculoModel();
        $vehiculo      = $vehiculoModel->find($id);

        if (!$vehiculo) {
            return redirect()->to('vehiculo_mostrar')
                             ->with('error', 'El vehículo no existe.');
        }

        $db = \Config\Database::connect();
        $tarjetasActivas = $db->table('tarjeta')
                              ->where('id_vehiculo', $id)
                              ->where('estado', 'ACTIVA')
                              ->countAllResults();
        if ($tarjetasActivas > 0) {
            return redirect()->to('vehiculo_mostrar')
                ->with('error', "No se puede desactivar: el vehículo tiene {$tarjetasActivas} tarjeta(s) ACTIVA(s) asignada(s).");
        }

        $viajesAbiertos = $db->table('viaje')
                             ->where('id_vehiculo', $id)
                             ->where('fecha_llegada', null)
                             ->countAllResults();
        if ($viajesAbiertos > 0) {
            return redirect()->to('vehiculo_mostrar')
                ->with('error', "No se puede desactivar: el vehículo tiene {$viajesAbiertos} viaje(s) en curso.");
        }

        $vehiculoModel->update($id, ['activo' => 0]);

        (new auditoriaModel())->registrar(
            (int) session('id'),
            'DESACTIVAR',
            'vehiculo',
            ['id' => $id, 'chapa' => $vehiculo['chapa']]
        );

        return redirect()->to('vehiculo_mostrar')
                         ->with('mensaje', 'Vehículo desactivado correctamente (conservado para reportes históricos).');
    }

    // ============================================================
    // HELPER: composición del layout — AHORA DEVUELVE EL ARRAY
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