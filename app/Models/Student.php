<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    public function studentClass()
    {
        return $this->belongsTo(StudentClass::class);
    }
protected $fillable = [
    'name',
    'email',
    'student_class_id',
];

}
