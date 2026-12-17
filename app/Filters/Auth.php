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

        // 2) Si se pasaron roles específicos, verificar
        if (!empty($arguments)) {
            $rolActual = (string) session()->get('rol');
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