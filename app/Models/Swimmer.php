<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Swimmer extends Model
{
    use HasFactory;

    const LEVELS = ['Beginner', 'Intermediate', 'Advanced', 'Competitive'];

    protected $fillable = ['first_name', 'last_name', 'age', 'level', 'email', 'phone'];

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }
}
