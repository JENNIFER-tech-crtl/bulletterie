<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Coupon extends Model
{
    protected $fillable = [
        'event_id', 'code', 'type', 'value', 'limit_usage', 'used_count', 'expires_at', 'is_active'
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function isValid()
    {
        if (!$this->is_active) return false;
        
        if ($this->expires_at && $this->expires_at->isPast()) return false;
        
        if ($this->limit_usage && $this->used_count >= $this->limit_usage) return false;
        
        return true;
    }

    public function calculateDiscount($total)
    {
        if ($this->type === 'percent') {
            return ($total * $this->value) / 100;
        }
        return min($this->value, $total);
    }
}
