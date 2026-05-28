<?php

namespace App\Models;  //namespace for the model

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model  //student model class
{
    use HasFactory;

    //Insert many fields at once
    protected $fillable = [
        'name',
        'email',
        'phone'
    ];
}