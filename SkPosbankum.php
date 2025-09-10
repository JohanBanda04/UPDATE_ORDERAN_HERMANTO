<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SkPosbankum extends Model
{
    use HasFactory;

    protected $table = 'sk_posbankum';

    protected $guarded = [
        'id'
    ];
}
