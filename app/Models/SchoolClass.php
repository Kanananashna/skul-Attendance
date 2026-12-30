<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class SchoolClass extends Model
{
    use HasFactory;

    protected $fillable = [
        'class_name',
        'class_identifier',
        'description',
        'status',
    ];

    public function students(): HasMany
    {
        return $this->hasMany(Student::class, 'school_class_id');
    }

    /**
     * Teachers assigned to this class.
     */
    public function teachers(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'class_teacher',
            'school_class_id',
            'teacher_id'
        )->where('role', 'teacher')
         ->withTimestamps();
    }
}
