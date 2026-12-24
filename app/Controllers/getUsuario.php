<?php
namespace App\Controllers;

/** Controlador de usuarios, perfiles y datos de acceso. */
class getUsuario extends ModuloBaseController
{
    public function mostrar() { return $this->mostrarModulo('usuario'); }
    public function insertar() { return $this->nuevoModulo('usuario'); }
    public function guardar() { return $this->guardarModulo('usuario'); }
    public function editar(int $id) { return $this->editarModulo('usuario', $id); }
    public function actualizar(int $id) { return $this->actualizarModulo('usuario', $id); }
    public function eliminar(int $id) { return $this->eliminarModulo('usuario', $id); }
    public function perfilMostrar(int $id) { return parent::perfilMostrar($id); }
    public function perfilEditar(int $id) { return parent::perfilEditar($id); }
    public function perfilActualizar(int $id) { return parent::perfilActualizar($id); }
}
