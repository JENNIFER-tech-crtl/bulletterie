<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Event;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    /**
     * Store a newly created coupon.
     */
    public function store(Request $request, $id)
    {
        $event = Event::findOrFail($id);
        
        // Security check
        if (auth()->user()->role !== 'Admin' && $event->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'code' => 'required|string|max:50|unique:coupons,code',
            'type' => 'required|in:fixed,percent',
            'value' => 'required|numeric|min:1',
            'limit_usage' => 'nullable|integer|min:1',
            'expires_at' => 'nullable|date',
        ]);

        Coupon::create([
            'event_id' => $event->id,
            'code' => strtoupper($request->code),
            'type' => $request->type,
            'value' => $request->value,
            'limit_usage' => $request->limit_usage,
            'expires_at' => $request->expires_at,
            'is_active' => true,
        ]);

        return back()->with('success', 'Code promo créé avec succès !');
    }

    /**
     * Delete a coupon.
     */
    public function destroy($id)
    {
        $coupon = Coupon::findOrFail($id);
        $event = $coupon->event;

        if (auth()->user()->role !== 'Admin' && $event->user_id !== auth()->id()) {
            abort(403);
        }

        $coupon->delete();
        return back()->with('success', 'Code promo supprimé.');
    }

    /**
     * AJAX: Check if a coupon is valid.
     */
    public function apply(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
            'event_id' => 'required|exists:events,id',
            'total' => 'required|numeric'
        ]);

        $coupon = Coupon::where('code', strtoupper($request->code))
            ->where('event_id', $request->event_id)
            ->first();

        if (!$coupon) {
            return response()->json(['success' => false, 'message' => 'Code promo invalide.']);
        }

        if (!$coupon->isValid()) {
            return response()->json(['success' => false, 'message' => 'Ce code est expiré ou épuisé.']);
        }

        $discount = $coupon->calculateDiscount($request->total);

        return response()->json([
            'success' => true,
            'discount' => (float)$discount,
            'new_total' => (float)($request->total - $discount),
            'coupon_id' => $coupon->id,
            'message' => 'Réduction de ' . number_format($discount, 0) . ' FCFA appliquée !'
        ]);
    }
}
