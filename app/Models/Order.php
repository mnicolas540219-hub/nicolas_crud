<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'rice_id',
        'quantity_kg',
        'price_per_kg',
        'total_amount',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function rice()
    {
        return $this->belongsTo(Rice::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
}
