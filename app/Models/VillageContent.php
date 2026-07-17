<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VillageContent extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'vision',
        'mission',
    ];
}
