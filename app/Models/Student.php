<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Facades\Storage;

class Student extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = "students";

    protected $fillable = [
        "name",
        "email",
        "mark",
        "password",
        "profile_image"
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'mark' => 'integer',
    ];

    protected $appends = ['profile_image_url'];

    public function getProfileImageUrlAttribute()
    {
        return $this->profile_image ? Storage::url($this->profile_image) : null;
    }

    // Make sure Laravel knows which column is the password
    public function getAuthPassword()
    {
        return $this->password;
    }
}
