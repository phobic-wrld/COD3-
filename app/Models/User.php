<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'profile_photo_path',
        'role', // free, premium, admin, etc.
    ];

    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Get the URL to the user's profile photo.
     */
    public function getProfilePhotoUrlAttribute(): string
    {
        if ($this->profile_photo_path) {
            return asset('storage/' . $this->profile_photo_path);
        }

        // Optional: your own default avatar
        if (file_exists(public_path('images/default-avatar.jpg'))) {
            return asset('images/default-avatar.jpg');
        }

        // Beautiful fallback avatar
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name)
            . '&background=6366f1&color=fff&bold=true&size=256';
    }

    /**
     * Check if user has access to a premium blog
     * Used in BlogController@show
     */
    // Inside App\Models\User class

public function paidBlogs()
{
    // This assumes you have a table named 'blog_user_accesses' from previous steps
    return $this->belongsToMany(Blog::class, 'blog_user_accesses', 'user_id', 'blog_id')
                ->withTimestamps();
}

// Helper to check access
public function hasAccessToBlog($blog)
{
    if ($this->role === 'admin') return true;
    return $this->paidBlogs()->where('blog_id', $blog->id)->exists();
}

    

    /**
     * Helper: Check if user is premium or admin
     */
    public function isPremium(): bool
    {
        return in_array($this->role, ['premium', 'admin', 'vip']);
    }

    /**
     * Helper: Check if user is admin
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}