<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    use HasFactory;

    protected $fillable = ['swimmer_id', 'swim_event_id', 'notes'];

    public function swimmer()
    {
        return $this->belongsTo(Swimmer::class);
    }

    public function swimEvent()
    {
        return $this->belongsTo(SwimEvent::class);
    }
}
