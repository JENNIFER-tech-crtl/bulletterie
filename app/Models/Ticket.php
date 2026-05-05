<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = [
        'order_id', 'ticket_type_id', 'reference_unique', 'est_scanne', 'date_scan'
    ];

    protected $casts = [
        'est_scanne' => 'boolean',
        'date_scan' => 'datetime',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function ticketType()
    {
        return $this->belongsTo(TicketType::class);
    }
}
