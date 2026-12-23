<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurpurVersion extends Model
{
    protected $connection = 'launcher-metadata';
    use HasFactory;
}
