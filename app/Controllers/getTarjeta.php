<?php
namespace App\Controllers;

/** Controlador de tarjetas magnéticas y sus asociaciones con vehículos/UEB. */
class getTarjeta extends ModuloBaseController
{
    public function mostrar() { return $this->mostrarModulo('tarjeta'); }
    public function insertar() { return $this->nuevoModulo('tarjeta'); }
    public function guardar() { return $this->guardarModulo('tarjeta'); }
    public function editar(int $id) { return $this->editarModulo('tarjeta', $id); }
    public function actualizar(int $id) { return $this->actualizarModulo('tarjeta', $id); }
    public function eliminar(int $id) { return $this->eliminarModulo('tarjeta', $id); }

    public function solicitarDesvinculacionFormulario(int $id)
    {
        if ((int) session('rol') !== 80) {
            return redirect()->to('tarjeta_mostrar')->with('error', 'Solo el Director Técnico puede iniciar una solicitud de desvinculación.');
        }

        $tarjeta = \\Config\\Database::connect()->table('tarjeta t')
            ->select('t.id_tarjeta, t.numero_tarjeta, t.estado, t.id_vehiculo, v.chapa, v.tipo_combustible, u.nombre_ueb')
            ->join('vehiculo v', 'v.id_vehiculo=t.id_vehiculo', 'left')
            ->join('ueb u', 'u.id_ueb=t.id_ueb')
            ->where('t.id_tarjeta', $id)
            ->get()->getRowArray();

        if (!$tarjeta || $tarjeta['id_vehiculo'] === null) {
            return redirect()->to('tarjeta_mostrar')->with('error', 'La tarjeta no existe o ya está desvinculada.');
        }

        $datos = $this->layout();
        $datos += ['titulo' => 'Solicitar desvinculación de tarjeta', 'tarjeta' => $tarjeta];
        return view('modulo/tarjeta_desvincular_formulario', $datos);
    }

    public function solicitarDesvinculacion(int $id)
    {
        if ((int) session('rol') !== 80) {
            return redirect()->to('tarjeta_mostrar')->with('error', 'Solo el Director Técnico puede iniciar una solicitud de desvinculación.');
        }

        $rules = [
            'motivo' => 'required|in_list[VENCIMIENTO,EXTRAVIO,DECISION_EMPRESA,OTRO]',
            'detalle' => 'required|min_length[5]|max_length[1000]',
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            $idSolicitud = (new \\App\\Models\\solicitudDesvinculacionTarjetaModel())->solicitar(
                $id,
                (int) session('id'),
                (string) $this->request->getPost('motivo'),
                (string) $this->request->getPost('detalle')
            );
            (new \\App\\Models\\auditoriaModel())->registrar(
                (int) session('id'), 'REQUEST_UNLINK', 'tarjeta',
                ['id_tarjeta' => $id, 'id_solicitud' => $idSolicitud, 'motivo' => $this->request->getPost('motivo')]
            );
            return redirect()->to('tarjeta_mostrar')->with('mensaje', 'Solicitud enviada al Director para su aprobación.');
        } catch (\\Throwable $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function desvinculacionesPendientes()
    {
        if ((int) session('rol') !== 90) {
            return redirect()->to('inicio')->with('error', 'Solo el Director puede revisar y aprobar estas solicitudes.');
        }
        $datos = $this->layout();
        $datos += [
            'titulo' => 'Solicitudes de desvinculación pendientes',
            'rows' => (new \\App\\Models\\solicitudDesvinculacionTarjetaModel())->getPendientes(),
        ];
        return view('modulo/tarjetas_desvinculacion_pendientes', $datos);
    }

    public function aprobarDesvinculacion(int $id)
    {
        if ((int) session('rol') !== 90) {
            return redirect()->to('inicio')->with('error', 'Solo el Director puede aprobar la desvinculación de una tarjeta.');
        }
        try {
            (new \\App\\Models\\solicitudDesvinculacionTarjetaModel())->aprobar($id, (int) session('id'));
            (new \\App\\Models\\auditoriaModel())->registrar(
                (int) session('id'), 'APPROVE_UNLINK', 'tarjeta', ['id_solicitud' => $id]
            );
            return redirect()->to('tarjeta_desvinculacion_pendientes')->with('mensaje', 'Tarjeta desvinculada correctamente. Se conservó su historial y saldo.');
        } catch (\\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function rechazarDesvinculacion(int $id)
    {
        if ((int) session('rol') !== 90) {
            return redirect()->to('inicio')->with('error', 'Solo el Director puede rechazar estas solicitudes.');
        }
        $motivo = trim((string) $this->request->getPost('motivo'));
        try {
            (new \\App\\Models\\solicitudDesvinculacionTarjetaModel())->rechazar($id, (int) session('id'), $motivo);
            (new \\App\\Models\\auditoriaModel())->registrar(
                (int) session('id'), 'REJECT_UNLINK', 'tarjeta', ['id_solicitud' => $id, 'motivo' => $motivo]
            );
            return redirect()->to('tarjeta_desvinculacion_pendientes')->with('mensaje', 'Solicitud rechazada. La tarjeta conserva su vínculo con el vehículo.');
        } catch (\\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

}
