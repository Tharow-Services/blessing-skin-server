<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NeoForgeVersion extends Model
{
    use HasFactory;
    protected $connection = 'launcher-metadata';
    protected function casts(): array
    {
        return [
            'recommended' => 'boolean',
        ];
    }
}
