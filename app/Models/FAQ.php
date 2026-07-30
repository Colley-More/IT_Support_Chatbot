<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FAQ extends Model
{
    //
    use HasFactory;

    /**
     * The table associated with the model.
     */
    protected $table = 'f_a_q_s';

    protected $fillable = [
        'category_id',
        'question',
        'answer',
        'status',
        'views',
    ];


    //Relationships
    public function category()
    {
        return $this->belongsTo(FAQCategory::class, 'category_id');
    }
}
