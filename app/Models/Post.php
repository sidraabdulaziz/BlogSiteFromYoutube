<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    // Relation for Comments of Post
    public function comments(){
        return $this->hasMany(Comment::class)->orderBy('id', 'desc');
    }

    // Post Belongs to Category
    public function category(){
        return $this->belongsTo(Category::class, 'cat_id');
    }
}
