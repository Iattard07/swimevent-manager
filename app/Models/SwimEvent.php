<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class SwimEvent extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'event_date', 'start_time', 'location', 'capacity', 'description'];

    protected $casts = ['event_date' => 'date'];

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    public function slug()
    {
        return Str::slug($this->title) ?: 'event';
    }
}
