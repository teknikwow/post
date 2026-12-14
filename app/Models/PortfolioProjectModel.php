<?php

namespace App\Models;

use CodeIgniter\Model;

class PortfolioProjectModel extends Model
{
    protected $table         = 'portfolio_projects';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'category_id',
        'title',
        'description',
        'location',
        'completed_at',
        'image_path',
    ];
    protected $useTimestamps = true;
    protected $returnType    = 'array';

    public function forCategory(int $categoryId): array
    {
        return $this->where('category_id', $categoryId)
            ->orderBy('completed_at', 'DESC')
            ->orderBy('id', 'DESC')
            ->findAll();
    }

    public function withCategory(int $id): ?array
    {
        return $this->select('portfolio_projects.*, service_categories.name AS category_name, service_categories.slug AS category_slug')
            ->join('service_categories', 'service_categories.id = portfolio_projects.category_id')
            ->find($id);
    }

    public function forAdmin(): array
    {
        return $this->select('portfolio_projects.*, service_categories.name AS category_name')
            ->join('service_categories', 'service_categories.id = portfolio_projects.category_id')
            ->orderBy('portfolio_projects.updated_at', 'DESC')
            ->findAll();
    }
}
