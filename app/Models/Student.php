<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
       'user_id',
       'classroom_id',
       'nisn',
       'created_by',
       'updated_by',
       'deleted_by',

    ];

    public function classroom() 
    {
        return $this->belongsTo(Classroom::class);
    }

    public function user() 
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
};