<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = ['order_id', 'proof_path', 'status', 'rejection_reason', 'verified_at'];

    protected $casts = ['verified_at' => 'datetime'];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
