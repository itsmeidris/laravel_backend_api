<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Student extends Model
{
    use HasFactory;

    //Wich fields can be mass assigned
    protected $fillable = [
        "name",
        "email",
        "mark",
        "profile_image"
    ];

    protected $casts = [
        'mark' => 'integer',
    ];

    // Add this to automatically include image URL in JSON responses
    protected $appends = ['profile_image_url'];

    //Access the full image URL
    public function getProfileImageUrlAttribute()
    {
        return $this->profile_image ? Storage::url($this->profile_image) : null;
    }
}
