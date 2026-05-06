<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model

{
    protected $fillable = [
        'title',
        'year',
        'category_id',
        'publisher_id',
        'author_id'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function publisher()
    {
        return $this->belongsTo(Publisher::class);
    }

    public function author()
    {
        return $this->belongsTo(Author::class);
    }
}
