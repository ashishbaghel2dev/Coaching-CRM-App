<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Hash;

class Student extends Model
{
    use HasFactory, SoftDeletes; // ✅ add this

    protected $fillable = [
        'academic_year',
        'user_id',
        'sibling_group_id',
        'admission_number',
        'student_id',
        'admission_date',
        'status',
        'program_type',
        'first_name',
        'last_name',
        'class_id',
        'gender',
        'date_of_birth',
        'religion',
        'category',
        'contact_number',
        'email',
        'father_name',
        'father_number',
        'mother_name',
        'mother_number',
        'address',
        'school_name',
        'course_name',
        'course_duration',
        'notes',
        'username',
        'password',
        'image',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'admission_date' => 'date',
        'date_of_birth' => 'date',
        'deleted_at' => 'datetime', // ✅ optional but good
    ];

    // =========================
    // 🔗 Relationships
    // =========================

    public function class()
    {
        return $this->belongsTo(ClassModel::class, 'class_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function fees()
    {
        return $this->hasMany(StudentFee::class, 'student_id');
    }

    public function siblings()
    {
        if (! $this->sibling_group_id) {
            return static::query()->whereRaw('1 = 0');
        }

        return static::where('sibling_group_id', $this->sibling_group_id)
            ->where('id', '!=', $this->id);
    }

    // =========================
    // 🔥 Extra Features
    // =========================

    // Full name accessor
    public function getFullNameAttribute()
    {
        return trim($this->first_name.' '.$this->last_name);
    }

    // Auto hash password
    public function setPasswordAttribute($value)
    {
        if (! empty($value)) {
            $this->attributes['password'] = Hash::needsRehash($value)
                ? Hash::make($value)
                : $value;
        }
    }

    public function bills()
    {
        return $this->hasMany(StudentBill::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function timetables()
    {
        return $this->belongsToMany(Timetable::class, 'student_timetable');
    }

    public function assignedTeachers()
    {
        return $this->belongsToMany(Teacher::class, 'teacher_student_access', 'student_id', 'teacher_id')
            ->withTimestamps();
    }

    public function profileUpdateRequests()
    {
        return $this->hasMany(StudentProfileUpdateRequest::class);
    }
}
