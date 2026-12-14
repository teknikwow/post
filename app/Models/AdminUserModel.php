<?php

namespace App\Models;

use CodeIgniter\Model;

class AdminUserModel extends Model
{
    protected $table         = 'admin_users';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['name', 'email', 'phone', 'password_hash', 'must_change_password'];
    protected $returnType    = 'array';
    protected $useTimestamps = true;

    public static function requiresPasswordChange(mixed $value): bool
    {
        if (is_bool($value)) {
            return $value;
        }

        return in_array(strtolower(trim((string) $value)), ['1', 't', 'true', 'yes', 'on'], true);
    }
}
