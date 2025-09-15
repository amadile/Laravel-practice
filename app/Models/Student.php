<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // Add this import

class Student extends Model
{
    use HasFactory;
    use SoftDeletes; // Use SoftDeletes trait for soft deleting records
    //
    protected $hidden=[
        'name', // Example of a field to hide
    ];
}
