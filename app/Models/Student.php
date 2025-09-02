<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    //Wich fields can be mass assigned
    protected $fillable = [
        "name",
        "email",
        "mark"
    ];
}
