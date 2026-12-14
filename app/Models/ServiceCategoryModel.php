<?php

namespace App\Models;

use CodeIgniter\Model;

class ServiceCategoryModel extends Model
{
    protected $table         = 'service_categories';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'slug',
        'name',
        'short_description',
        'description',
        'icon',
        'sort_order',
        'image_path',
    ];
    protected $useTimestamps = true;
    protected $returnType    = 'array';

    public function getCatalog(): array
    {
        $catalog = [];
        foreach ($this->orderBy('sort_order', 'ASC')->orderBy('name', 'ASC')->findAll() as $category) {
            $catalog[$category['slug']] = [
                'id'          => (int) $category['id'],
                'slug'        => $category['slug'],
                'name'        => $category['name'],
                'short'       => $category['short_description'],
                'description' => $category['description'],
                'icon'        => $category['icon'],
                'image_path'  => $category['image_path'],
            ];
        }

        return $catalog;
    }
}
