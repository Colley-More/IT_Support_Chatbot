<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FAQCategory extends Model
{
    //
    use HasFactory;

    /**
     * The table associated with the model.
     */
    protected $table = 'f_a_q_categories';

    protected $fillable = [
        'name',
        'description',
    ];


    //Relationships
    public function faqs()
    {
        return $this->hasMany(FAQ::class, 'category_id');
    }
}
