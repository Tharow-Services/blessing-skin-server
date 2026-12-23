<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FabricLoaderVersion extends Model
{

    protected $connection = 'launcher-metadata';

    use HasFactory;

    protected function casts(): array
    {
        return [
            'clientJson' => 'array',
            'serverJson' => 'array',
            'stable' => 'boolean',
            'legacy' => 'boolean',
        ];
    }
}
