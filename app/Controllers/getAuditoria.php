<?php
namespace App\Controllers;

/** Controlador de consulta del historial de auditoría (solo lectura). */
class getAuditoria extends ModuloBaseController
{
    public function mostrar() { return $this->mostrarModulo('auditoria'); }
}
