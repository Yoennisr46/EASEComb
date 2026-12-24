<?php
namespace App\Controllers;

/** Controlador de precios y vigencias del combustible. */
class getPrecio extends ModuloBaseController
{
    public function mostrar() { return $this->mostrarModulo('precio'); }
    public function insertar() { return $this->nuevoModulo('precio'); }
    public function guardar() { return $this->guardarModulo('precio'); }
    public function editar(int $id) { return $this->editarModulo('precio', $id); }
    public function actualizar(int $id) { return $this->actualizarModulo('precio', $id); }
    public function eliminar(int $id) { return $this->eliminarModulo('precio', $id); }
}
