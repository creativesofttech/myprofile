<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\AsArrayObject;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'project_title',
    'url',
    'client',
    'category',
    'client_logo_path',
    'featured_image_path',
    'tech_stack',
    'is_active',
    'featured',
])]
class Project extends Model
{
    public const SUGGESTED_CATEGORIES = [
        'Business',
        'Ecommerce',
        'SaaS / CRM',
        'Web Application',
        'API & Backend',
        'AI & Automation',
    ];

    protected function casts(): array
    {
        return [
            'tech_stack' => AsArrayObject::class,
            'is_active' => 'boolean',
            'featured' => 'boolean',
        ];
    }
}
