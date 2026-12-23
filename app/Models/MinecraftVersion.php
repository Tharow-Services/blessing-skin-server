<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MinecraftVersion extends Model
{
    protected $connection = 'launcher-metadata';
    use HasFactory;

    protected function casts(): array
    {
        return [
            'hasServer' => 'boolean',
        ];
    }
}
