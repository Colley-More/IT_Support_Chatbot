<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Embedding extends Model
{
    use HasFactory;

    protected $fillable = [

        'entity_type',

        'entity_id',

        'model',

        'dimensions',

        'embedding',

    ];

    protected $casts = [

        'embedding' => 'array',

    ];
}
