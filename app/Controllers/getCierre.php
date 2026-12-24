<?php
namespace App\Controllers;

/** Controlador de cierres mensuales por UEB. */
class getCierre extends ModuloBaseController
{
    public function mostrar() { return $this->mostrarModulo('cierre'); }
    public function nuevo() { return parent::cierreNuevo(); }
    public function guardar() { return parent::cierreGuardar(); }
}
