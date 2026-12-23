<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaperVersion extends Model
{
    use HasFactory;
    protected $connection = 'launcher-metadata';

    protected function casts(): array
    {
        return [
            'promoted' => 'boolean',
        ];
    }
}
