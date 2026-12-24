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
}
