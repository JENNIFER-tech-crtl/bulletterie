<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TicketType extends Model
{
    protected $fillable = ['event_id', 'name', 'price', 'capacity', 'sold', 'promo_price', 'promo_start', 'promo_end'];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}
