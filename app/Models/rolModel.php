<?php

namespace App\Models;

use CodeIgniter\Model;

class rolModel extends Model
{
    protected $table            = 'rol';
    protected $primaryKey       = 'id_rol';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;

    protected $allowedFields = ['nombre_rol', 'nivel_permiso'];

    protected $validationRules = [
        'nombre_rol'    => 'required|max_length[50]|is_unique[rol.nombre_rol,id_rol,{id_rol}]',
        'nivel_permiso' => 'required|integer|greater_than_equal_to[0]',
    ];

    protected $validationMessages = [
        'nombre_rol' => [
            'is_unique' => 'Ya existe un rol con ese nombre.',
        ],
    ];

    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // ============================================================
    // CONSTANTES DE ROLES (según el MER)
    // ============================================================
    public const ADMINISTRADOR    = 1;
    public const ESPECIALISTA     = 2;
    public const DIRECTOR_TECNICO = 3;
    public const DIRECTOR_GENERAL = 4;

    // ============================================================
    // HELPERS
    // ============================================================

    /**
     * Devuelve el nivel_permiso (100, 90, 80, 70) como string para
     * que coincida con los filtros de rutas: auth:80,90,100.
     */
    public function nivelPorId(int $idRol): string
    {
        $fila = $this->select('nivel_permiso')->find($idRol);
        return $fila ? (string) $fila['nivel_permiso'] : '0';
    }

    public function getTodos(): array
    {
        return $this->orderBy('nivel_permiso', 'DESC')->findAll();
    }
}