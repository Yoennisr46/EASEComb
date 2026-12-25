<?php
namespace App\Controllers;

/** Controlador de reportes SIEN, BC-3/BC-4 y rendimiento. */
class getReporte extends ModuloBaseController
{
    public function mostrar() { return parent::reporte(); }
    public function rendimiento() { return parent::rendimiento(); }
}
