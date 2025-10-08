<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Payment;

class PaymentService
{
    public function process(Booking $booking): Payment
    {
        $shouldSucceed = rand(0, 100) >= 10; // 90% success
        $amount = $booking->ticket->price * $booking->quantity;

        return Payment::create([
            'booking_id' => $booking->id,
            'amount' => $amount,
            'status' => $shouldSucceed ? 'success' : 'failed',
        ]);
    }
}


