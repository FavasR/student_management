<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AcademicYear extends Model
{
    protected $fillable = ['name', 'is_current'];

    public function terms()
    {
        return $this->hasMany(Term::class);
    }
}