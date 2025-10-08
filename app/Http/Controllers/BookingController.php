<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Ticket;
use Illuminate\Http\Request;
use App\Http\Requests\Booking\BookingStoreRequest;

class BookingController extends Controller
{
    public function store(BookingStoreRequest $request, Ticket $ticket)
    {
        $data = $request->validated();

        if ($ticket->quantity < $data['quantity']) {
            return response()->json(['message' => 'Insufficient quantity'], 422);
        }

        $booking = Booking::create([
            'user_id' => $request->user()->id,
            'ticket_id' => $ticket->id,
            'quantity' => $data['quantity'],
            'status' => 'pending',
        ]);

        // Reduce available quantity
        $ticket->decrement('quantity', $data['quantity']);

        return response()->json(['data' => $booking], 201);
    }

    public function index(Request $request)
    {
        $bookings = Booking::with('ticket.event')
            ->where('user_id', $request->user()->id)
            ->orderByDesc('id')
            ->paginate(10);
        return response()->json(['data' => $bookings]);
    }

    public function cancel(Request $request, Booking $booking)
    {
        if ($booking->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }
        if ($booking->status === 'cancelled') {
            return response()->json(['message' => 'Already cancelled'], 422);
        }
        $booking->status = 'cancelled';
        $booking->save();

        // restore ticket quantity
        $booking->ticket->increment('quantity', $booking->quantity);

        return response()->json(['data' => $booking]);
    }
}


