<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany; 
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Course extends Model
{
    //
    Use SoftDeletes;

    //kolom yang harus diisi, selain kolom ini atur sendiri oleh laravel
    protected $fillable = [
        'name', 
        'slug',
        'thumbnail',
        'about',
        'is_popular',
        'category_id',
    ];

    //mutator untuk slug
    //contoh: 
    //name = web design
    //slug = web-design, jadi link nya nanti seperti ini = https:...../web-design
    //name nya diganti, maka slug nya otomatis berganti juga

    protected function setNameAttribute($value)
    {
        $this->attributes['name'] = $value;
        $this->attributes['slug'] = Str::slug($value);
    }

    //relasi
    public function benefits(): HasMany
    {
        return $this->hasMany(CourseBenefit::class);
    }

    public function courseSections(): HasMany
    {
        return $this->hasMany(CourseSection::class, 'course_id');
    }

    public function courseStudents(): HasMany
    {
        return $this->hasMany(CourseStudent::class, 'course_id');
    }

    public function courseMentors(): HasMany
    {
        return $this->hasMany(CourseMentor::class, 'course_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function getContentCountAttribute()
    {
        return $this->courseSections->sum(function ($section){
            return $section->sectionContents->count();
        });
    }

}
