<?php
namespace App\Controllers;

class getViaje extends ModuloBaseController
{
    public function mostrar() { return $this->mostrarModulo('viaje'); }
    public function insertar() { return $this->nuevoModulo('viaje'); }
    public function guardar() { return $this->guardarModulo('viaje'); }

    public function aprobar(int $id)
    {
        if (!in_array((int) session('rol'), [80, 90, 100], true)) {
            return redirect()->to('inicio')->with('error', 'No tiene permisos para autorizar viajes.');
        }
        try {
            if (!(new \\App\\Models\\viajeModel())->aprobar($id, (int) session('id'))) {
                throw new \\RuntimeException('No se pudo aprobar el viaje.');
            }
            (new \\App\\Models\\auditoriaModel())->registrar(
                (int) session('id'), 'APPROVE', 'viaje', ['id' => $id]
            );
            return redirect()->to('viaje_mostrar')->with('mensaje', 'Viaje autorizado correctamente.');
        } catch (\\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function rechazar(int $id)
    {
        if (!in_array((int) session('rol'), [80, 90, 100], true)) {
            return redirect()->to('inicio')->with('error', 'No tiene permisos para rechazar viajes.');
        }
        $motivo = trim((string) $this->request->getPost('motivo'));
        try {
            if (!(new \\App\\Models\\viajeModel())->rechazar($id, (int) session('id'), $motivo)) {
                throw new \\RuntimeException('No se pudo rechazar el viaje.');
            }
            (new \\App\\Models\\auditoriaModel())->registrar(
                (int) session('id'), 'REJECT', 'viaje', ['id' => $id, 'motivo' => $motivo]
            );
            return redirect()->to('viaje_mostrar')->with('mensaje', 'Viaje rechazado.');
        } catch (\\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function cerrarFormulario(int $id)
    {
        $db = \Config\Database::connect();
        $viaje = $db->table('viaje vi')
            ->select('vi.*, v.chapa, v.tipo_combustible, v.norma_consumo, v.unidad_norma, t.numero_tarjeta, t.saldo_litros')
            ->join('vehiculo v', 'v.id_vehiculo = vi.id_vehiculo')
            ->join('tarjeta t', "t.id_vehiculo = v.id_vehiculo AND t.estado = 'ACTIVA'", 'left')
            ->where('vi.id_viaje', $id)
            ->get()->getRowArray();

        if (!$viaje) return redirect()->to('viaje_mostrar')->with('error', 'El viaje no existe.');
        if (($viaje['estado_autorizacion'] ?? '') !== 'APROBADO') return redirect()->to('viaje_mostrar')->with('error', 'El viaje debe ser autorizado antes de cerrarse.');
        if (!empty($viaje['fecha_llegada'])) return redirect()->to('viaje_mostrar')->with('error', 'Este viaje ya está cerrado.');

        $datos = $this->layout();
        $datos += ['titulo' => 'Cerrar viaje', 'viaje' => $viaje, 'fechaLlegadaInicial' => date('Y-m-d\TH:i')];
        return view('modulo/viaje_cierre_formulario', $datos);
    }

    public function cerrar(int $id)
    {
        $fechaOriginal = trim((string) $this->request->getPost('fecha_llegada'));
        $fechaNormalizada = null;
        foreach (['Y-m-d\TH:i', 'Y-m-d\TH:i:s'] as $formato) {
            $fecha = \DateTime::createFromFormat('!' . $formato, $fechaOriginal);
            $errores = \DateTime::getLastErrors();
            if ($fecha !== false
                && ($errores === false || ($errores['warning_count'] === 0 && $errores['error_count'] === 0))
                && $fecha->format($formato) === $fechaOriginal) {
                $fechaNormalizada = $fecha->format('Y-m-d H:i:s');
                break;
            }
        }

        $datosCierre = [
            'fecha_llegada' => $fechaNormalizada,
            'kilometros_recorridos' => $this->request->getPost('kilometros_recorridos'),
            'carga_transportada_t' => $this->request->getPost('carga_transportada_t'),
            'observaciones' => trim((string) $this->request->getPost('observaciones')),
        ];
        $validacion = $this->validate([
            'kilometros_recorridos' => 'required|decimal|greater_than[0]',
            'carga_transportada_t' => 'permit_empty|decimal|greater_than_equal_to[0]',
            'observaciones' => 'permit_empty|max_length[1000]',
        ]);
        if ($fechaNormalizada === null || !$validacion) {
            $errores = $validacion ? [] : $this->validator->getErrors();
            if ($fechaNormalizada === null) $errores['fecha_llegada'] = 'Indique una fecha de llegada válida.';
            return redirect()->back()->withInput()->with('errors', $errores);
        }

        try {
            $resultado = (new \App\Models\viajeModel())->cerrar($id, $datosCierre, (int) session('id'));
            (new \App\Models\auditoriaModel())->registrar(
                (int) session('id'), 'CLOSE', 'viaje',
                ['id' => $id, 'movimiento_consumo' => $resultado['id_movimiento'], 'litros' => $resultado['litros'], 'importe' => $resultado['importe']]
            );
            return redirect()->to('viaje_mostrar')->with(
                'mensaje',
                'Viaje cerrado. Se registró un consumo pendiente de aprobación de ' . number_format($resultado['litros'], 2) .
                ' L de ' . ($resultado['tipo_combustible'] === 'Diesel' ? 'Diésel' : 'Gasolina') .
                ' por ' . number_format($resultado['importe'], 2) . ' CUP. El saldo no cambia hasta que un autorizador apruebe el movimiento.'
            );
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function eliminar(int $id) { return $this->eliminarModulo('viaje', $id); }
}
