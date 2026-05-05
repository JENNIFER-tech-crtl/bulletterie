<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Order;
use App\Models\Payout;

#[Fillable(['name', 'email', 'password', 'role', 'avatar', 'organization_name', 'first_name', 'last_name', 'organizer_id'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function publishedEvents()
    {
        return $this->hasMany(Event::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function payouts()
    {
        return $this->hasMany(Payout::class);
    }

    public function getAvailableBalanceAttribute()
    {
        // 1. Total Successful Sales (from all their events)
        $totalSales = Order::where('status', 'payé')
            ->whereHas('orderItems.ticketType.event', function($q) {
                $q->where('user_id', $this->id);
            })->sum('total_amount');

        // 2. Net Income (e.g. 97% after 3% commission)
        $commissionRate = (100 - (env('PLATFORM_COMMISSION', 3))) / 100;
        $netIncome = $totalSales * $commissionRate;

        // 3. Subtract Already Paid Out OR Pending
        $payoutsSum = $this->payouts()->whereIn('status', ['paid', 'pending'])->sum('amount');

        return max(0, $netIncome - $payoutsSum);
    }
}
