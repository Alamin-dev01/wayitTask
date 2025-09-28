<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Sale extends Model
{
    use SoftDeletes;

     protected $fillable = [
        'user_id',
        'sale_date',
        'total',
    ];

    protected $casts = [
        'sale_date' => 'date',
        'total' => 'decimal:2',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function saleItems()
    {
        return $this->hasMany(SaleItem::class);
    }



    protected $dates = ['sale_date', 'deleted_at'];





    public function notes()
    {
        return $this->morphMany(Note::class, 'notable');
    }

    // Accessor for formatted grand total
    public function getFormattedTotalAttribute(): string
    {
        return number_format($this->total, 2) . ' BDT';
    }

    // Mutator example for cleaning notes (if notes were a field here)
    // But notes are polymorphic, so this is just an example if needed for other fields.
}
