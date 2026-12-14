<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table         = 'products';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'name',
        'purchase_price',
        'unit_price',
        'image_path',
    ];
    protected $useTimestamps = true;
    protected $returnType    = 'array';
}
