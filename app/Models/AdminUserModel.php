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
}
