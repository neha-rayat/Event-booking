<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use App\Notifications\BookingConfirmed;
use App\Services\PaymentService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function pay(Request $request, Booking $booking, PaymentService $payments)
    {
        if ($booking->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $payment = $payments->process($booking);
        if ($payment->status === 'success') {
            $booking->status = 'confirmed';
            $booking->save();
            $request->user()->notify(new BookingConfirmed($booking));
        }

        return response()->json(['data' => $payment]);
    }

    public function show(Payment $payment)
    {
        return response()->json(['data' => $payment->load('booking')]);
    }
}


