<?php

namespace App\Models;

use CodeIgniter\Model;

class CompanyProfileModel extends Model
{
    protected $table         = 'company_profile';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'company_name',
        'brand_subtitle',
        'hero_eyebrow',
        'hero_title',
        'hero_accent',
        'hero_description',
        'about_eyebrow',
        'about_title',
        'about_accent',
        'about_description',
        'contact_eyebrow',
        'contact_title',
        'contact_accent',
        'contact_description',
        'phone',
        'whatsapp',
        'email',
    ];
    protected $useTimestamps = true;
    protected $returnType    = 'array';
}
