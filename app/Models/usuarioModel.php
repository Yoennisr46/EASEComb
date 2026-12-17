<?php

namespace App\Models;

use CodeIgniter\Model;

class usuarioModel extends Model
{
    protected $table            = 'usuario';
    protected $primaryKey       = 'id_usuario';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;

    protected $allowedFields = [
        'nombre_usuario',
        'contrasena',
        'id_rol',
        'id_ueb',
        'activo',
    ];

    protected $useTimestamps = false;

    protected $validationRules = [
        'nombre_usuario' => 'required|max_length[50]|is_unique[usuario.nombre_usuario,id_usuario,{id_usuario}]',
        'id_rol'         => 'required|integer|is_not_unique[rol.id_rol]',
        'id_ueb'         => 'permit_empty|integer|is_not_unique[ueb.id_ueb]',
        'activo'         => 'permit_empty|in_list[0,1]',
    ];

    protected $validationMessages = [
        'nombre_usuario' => [
            'is_unique' => 'Ya existe un usuario con ese nombre.',
        ],
    ];

    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // ============================================================
    // AUTENTICACIÓN
    // ============================================================

    /**
     * Verifica credenciales. Devuelve el registro con rol y UEB o null.
     */
    public function autenticar(string $nombreUsuario, string $contrasena): ?array
    {
        $usuario = $this->select('usuario.*, rol.nombre_rol, rol.nivel_permiso, ueb.nombre_ueb')
                        ->join('rol', 'rol.id_rol = usuario.id_rol')
                        ->join('ueb', 'ueb.id_ueb = usuario.id_ueb', 'left')
                        ->where('usuario.nombre_usuario', $nombreUsuario)
                        ->where('usuario.activo', 1)
                        ->first();

        if (!$usuario) {
            return null;
        }

        if (!password_verify($contrasena, $usuario['contrasena'])) {
            return null;
        }

        return $usuario;
    }

    /**
     * Hashea la contraseña antes de guardarla.
     */
    public function hashear(string $contrasenaPlana): string
    {
        return password_hash($contrasenaPlana, PASSWORD_DEFAULT);
    }

    public function getConRol(): array
    {
        return $this->select('usuario.id_usuario, usuario.nombre_usuario, usuario.activo,
                              usuario.id_ueb, rol.nombre_rol, ueb.nombre_ueb')
                    ->join('rol', 'rol.id_rol = usuario.id_rol')
                    ->join('ueb', 'ueb.id_ueb = usuario.id_ueb', 'left')
                    ->orderBy('usuario.nombre_usuario', 'ASC')
                    ->findAll();
    }
}