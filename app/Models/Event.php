<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = ['category_id', 'user_id', 'title', 'slug', 'description', 'date', 'venue', 'city', 'country', 'thumbnail', 'featured', 'status', 'published_at', 'published_until', 'latitude', 'longitude'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function ticketTypes()
    {
        return $this->hasMany(TicketType::class);
    }

    public function requests()
    {
        return $this->hasMany(EventRequest::class);
    }

    public function payouts()
    {
        return $this->hasMany(Payout::class);
    }

    public function getAvailableBalanceAttribute()
    {
        // 1. Total Successful Sales for THIS event
        $totalSales = $this->ticketTypes->reduce(function($carry, $tt) {
            return $carry + ($tt->sold * $tt->price);
        }, 0);

        // 2. Net Income (e.g. 97% after 3% commission)
        $commissionRate = (100 - (env('PLATFORM_COMMISSION', 3))) / 100;
        $netIncome = $totalSales * $commissionRate;

        // 3. Subtract Already Paid Out OR Pending for THIS event
        $payoutsSum = $this->payouts()->whereIn('status', ['paid', 'pending'])->sum('amount');

        return max(0, $netIncome - $payoutsSum);
    }

    public function coupons()
    {
        return $this->hasMany(Coupon::class);
    }
}
