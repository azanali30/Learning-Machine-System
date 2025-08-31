<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchoolClass extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'teacher_id', 'is_active'];  // Adjust if your columns are different

    public function students()
    {
        return $this->hasMany(Student::class, 'class_id'); // assuming class_id is FK in students table
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'teacher_id');
    }
}
