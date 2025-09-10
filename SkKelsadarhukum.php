<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SkKelsadarhukum extends Model
{
    use HasFactory;

    protected $table = 'sk_kelsadarhukum';

    protected $guarded = [
        'id'
    ];
}
