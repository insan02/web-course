<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany; 
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Category extends Model
{
    //
    Use SoftDeletes;

    //kolom yang harus diisi, selain kolom ini atur sendiri oleh laravel
    protected $fillable = [
        'name', 
        'slug',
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
    public function courses(): HasMany
    {
        return $this->hasMany(Course::class);
    }
}
