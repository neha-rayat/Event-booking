<?php

namespace App\Http\Middleware;

use App\Models\Booking;
use Closure;
use Illuminate\Http\Request;

class PreventDoubleBooking
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        $ticketId = (int) ($request->route('id') ?? $request->input('ticket_id'));
        if ($user && $ticketId) {
            $exists = Booking::where('user_id', $user->id)
                ->where('ticket_id', $ticketId)
                ->whereIn('status', ['pending', 'confirmed'])
                ->exists();
            if ($exists) {
                return response()->json(['message' => 'Duplicate booking detected'], 422);
            }
        }
        return $next($request);
    }
}


