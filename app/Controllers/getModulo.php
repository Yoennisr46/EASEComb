<?php
namespace App\Controllers;

/** Compatibilidad temporal con las antiguas rutas genéricas. */
class getModulo extends ModuloBaseController
{
    public function mostrar(string $mod) { return $this->mostrarModulo($mod); }
    public function nuevo(string $mod) { return $this->nuevoModulo($mod); }
    public function guardar(string $mod) { return $this->guardarModulo($mod); }
    public function editar(string $mod, int $id) { return $this->editarModulo($mod, $id); }
    public function actualizar(string $mod, int $id) { return $this->actualizarModulo($mod, $id); }
    public function eliminar(string $mod, int $id) { return $this->eliminarModulo($mod, $id); }
}
