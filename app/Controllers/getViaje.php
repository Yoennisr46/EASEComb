<?php
namespace App\Controllers;

/** Controlador de viajes y recorridos de los vehículos. */
class getViaje extends ModuloBaseController
{
    public function mostrar() { return $this->mostrarModulo('viaje'); }
    public function insertar() { return $this->nuevoModulo('viaje'); }
    public function guardar() { return $this->guardarModulo('viaje'); }
    public function editar(int $id) { return $this->editarModulo('viaje', $id); }
    public function actualizar(int $id) { return $this->actualizarModulo('viaje', $id); }
    public function eliminar(int $id) { return $this->eliminarModulo('viaje', $id); }
}
