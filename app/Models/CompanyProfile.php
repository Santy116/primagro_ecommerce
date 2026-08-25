<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'company_name',
    'tagline',
    'hero_title',
    'hero_subtitle',
    'hero_image',
    'about',
    'vision',
    'mission',
    'address',
    'email',
    'phone',
    'whatsapp',
    'instagram',
    'facebook',
    'youtube',
    'map_link',
    'logo',
    'translations',
])]
class CompanyProfile extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'translations' => 'array',
        ];
    }
}