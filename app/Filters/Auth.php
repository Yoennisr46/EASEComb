<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class Auth implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // 1) Si no hay sesión iniciada → al login
        if (!session()->get('authenticated')) {
            return redirect()->to('login');
        }

        // Administrador (nivel 100): acceso total a todas las rutas protegidas.
        // Este bypass solo omite el filtro de rol; los filtros CSRF siguen ejecutándose.
        $rolActual = (string) session()->get('rol');
        if ($rolActual === '100') {
            return null;
        }

        // Para el resto de los usuarios se respetan los niveles definidos en cada ruta.
        if (!empty($arguments)) {
            $rolesPermitidos = array_map('strval', $arguments);
            if (!in_array($rolActual, $rolesPermitidos, true)) {
                return redirect()->to('/')
                    ->with('error', 'Acceso denegado: no tienes permisos suficientes para esta sección.');
            }
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Nada
    }
}