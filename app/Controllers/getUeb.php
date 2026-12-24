<?php
namespace App\Controllers;

/** Controlador del catálogo de Unidades Empresariales de Base. */
class getUeb extends ModuloBaseController
{
    public function mostrar() { return $this->mostrarModulo('ueb'); }
    public function insertar() { return $this->nuevoModulo('ueb'); }
    public function guardar() { return $this->guardarModulo('ueb'); }
    public function editar(int $id) { return $this->editarModulo('ueb', $id); }
    public function actualizar(int $id) { return $this->actualizarModulo('ueb', $id); }
    public function eliminar(int $id) { return $this->eliminarModulo('ueb', $id); }
}
