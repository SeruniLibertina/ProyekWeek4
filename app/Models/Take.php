<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Take extends Model
{
    use HasFactory;
    
    protected $table = 'takes';
    protected $fillable = [
        'student_id',
        'course_id',
        'enroll_date'
    ];

    public $timestamps = false; // karena tidak ada created_at / updated_at
}


// namespace App\Models;

// use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\Relations\BelongsTo;

// class Take extends Model
// {
//     use HasFactory;
    
//     protected $table = 'takes';
//     public $incrementing = false; // Karena composite key
    
//     protected $fillable = [
//         'student_id',
//         'course_id',
//         'enroll_date'
//     ];

//     protected $casts = [
//         'enroll_date' => 'date'
//     ];

//     // Relasi dengan Student
//     public function student(): BelongsTo
//     {
//         return $this->belongsTo(Student::class, 'student_id', 'student_id');
//     }

//     // Relasi dengan Course
//     public function course(): BelongsTo
//     {
//         return $this->belongsTo(Course::class, 'course_id', 'course_id');
//     }
// } -->