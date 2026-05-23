<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{

    protected $fillable = [
        
        'blog_title',
        'author_name',
        'category',
        'status',
        'slug',
        'blog_image',
        'publish_date',
        'blog_content',
    ];
    /** @use HasFactory<\Database\Factories\BlogFactory> */
    use HasFactory;
}
