<?php

namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Model;

class Student extends Authenticatable
{
    protected $fillable = [
        'admission_number', 'first_name', 'last_name', 'email',
        'username', 'password', 'class', 'gender',
        'date_of_birth', 'phone', 'parent_name', 'parent_phone'
    ];

    protected $hidden = ['password'];

    public function marks()
    {
        return $this->hasMany(Mark::class);
    }

    public function getFullNameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }
}