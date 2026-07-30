<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KnowledgeBaseArticle extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'title',
        'created_by',
        'slug',
        'summary',
        'content',
        'status',
        'views',
    ];

    public function category()
    {
        return $this->belongsTo(KnowledgeBaseCategory::class, 'category_id');
    }
    public function author()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
