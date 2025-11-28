<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'category',
        'image_url',
        'premium',
        'user_id'
    ];

    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }


    public function index()
    {
        // Get the latest 3 posts
        $latestPosts = Blog::latest()->take(3)->get();

        return view('home', compact('latestPosts'));
    }
}