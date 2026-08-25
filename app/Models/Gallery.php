<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'title',
    'image',
    'description',
    'status',
    'translations',
])]
class Gallery extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'translations' => 'array',
        ];
    }
}