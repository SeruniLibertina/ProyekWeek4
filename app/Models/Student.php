<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Student extends Model
{
    use HasFactory;
    
    protected $table = 'students';
    protected $primaryKey = 'student_id';
    
    protected $fillable = [
        'user_id',
        'entry_year'
    ];

    // Relasi dengan User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    // Relasi dengan Takes (banyak)
    public function takes(): HasMany
    {
        return $this->hasMany(Take::class, 'student_id', 'student_id');
    }

public function courses()
{
    return $this->belongsToMany(Course::class, 'takes', 'student_id', 'course_id')
                ->withTimestamps();
}

}