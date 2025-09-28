<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    protected $fillable = ['note'];

    public function notable()
    {
        return $this->morphTo();
    }

    // Mutator to capitalize note field input
    public function setNoteAttribute($value)
    {
        $this->attributes['note'] = ucfirst($value);
    }
}
