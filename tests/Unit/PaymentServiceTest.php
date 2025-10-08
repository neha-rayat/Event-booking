<?php

namespace Tests\Unit;

use App\Models\Booking;
use App\Models\Event;
use App\Models\Ticket;
use App\Models\User;
use App\Services\PaymentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_process_creates_payment_record(): void
    {
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);
        $organizer = User::factory()->create();
        $organizer->assignRole('organizer');
        $customer = User::factory()->create();
        $customer->assignRole('customer');
        $event = Event::factory()->create(['created_by' => $organizer->id]);
        $ticket = Ticket::factory()->create(['event_id' => $event->id, 'price' => 20]);
        $booking = Booking::factory()->create(['user_id' => $customer->id, 'ticket_id' => $ticket->id, 'quantity' => 3, 'status' => 'pending']);

        $service = new PaymentService();
        $payment = $service->process($booking);

        $this->assertEquals($booking->id, $payment->booking_id);
        $this->assertEquals(60.0, (float) $payment->amount);
        $this->assertContains($payment->status, ['success', 'failed']);
    }
}


