<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    use HasFactory;
    
    protected $table = 'courses';
    protected $primaryKey = 'course_id';
    
    protected $fillable = [
        'course_name',
        'credits'
    ];

    // Relasi dengan Takes
    public function takes(): HasMany
    {
        return $this->hasMany(Take::class, 'course_id', 'course_id');
    }

public function students()
{
    return $this->belongsToMany(Student::class, 'takes', 'course_id', 'student_id')
                ->withPivot('enroll_date')
                ->withTimestamps();
}

}
