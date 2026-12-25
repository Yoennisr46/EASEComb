<?php
namespace App\Controllers;

/** Controlador de movimientos de combustible, aprobaciones y rechazos. */
class getMovimiento extends ModuloBaseController
{
    public function mostrar() { return $this->mostrarModulo('movimiento'); }
    public function insertar() { return $this->nuevoModulo('movimiento'); }
    public function guardar() { return $this->guardarModulo('movimiento'); }
    public function eliminar(int $id) { return $this->eliminarModulo('movimiento', $id); }
    public function pendientes()
    {
        $datos = $this->layout();
        $datos['titulo'] = 'Movimientos pendientes de aprobación';
        $datos['rows'] = (new \App\Models\movimientoCombustibleModel())->getPendientes();

        return view('modulo/movimientos_pendientes', $datos);
    }
    public function aprobar(int $id) { return parent::aprobar($id); }
    public function rechazar(int $id) { return parent::rechazar($id); }
}
