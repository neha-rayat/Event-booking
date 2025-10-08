<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventBookingPaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_organizer_can_create_event_and_ticket(): void
    {
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);
        $organizer = User::factory()->create();
        $organizer->assignRole('organizer');
        $token = $organizer->createToken('auth')->plainTextToken;

        $eventRes = $this->withToken($token)->postJson('/api/events', [
            'title' => 'My Event',
            'description' => 'Desc',
            'date' => now()->addDays(10)->toDateTimeString(),
            'location' => 'NYC',
        ]);
        $eventRes->assertCreated();
        $eventId = $eventRes->json('data.id');

        $ticketRes = $this->withToken($token)->postJson("/api/events/{$eventId}/tickets", [
            'type' => 'VIP',
            'price' => 100,
            'quantity' => 50,
        ]);
        $ticketRes->assertCreated();
    }

    public function test_customer_can_book_and_pay(): void
    {
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);
        $organizer = User::factory()->create();
        $organizer->assignRole('organizer');
        $customer = User::factory()->create();
        $customer->assignRole('customer');
        $customerToken = $customer->createToken('auth')->plainTextToken;

        $event = Event::factory()->create(['created_by' => $organizer->id]);
        $ticket = Ticket::factory()->create(['event_id' => $event->id, 'quantity' => 10, 'price' => 25]);

        $bookingRes = $this->withToken($customerToken)->postJson("/api/tickets/{$ticket->id}/bookings", [
            'quantity' => 2,
        ]);
        $bookingRes->assertCreated();
        $bookingId = $bookingRes->json('data.id');

        $paymentRes = $this->withToken($customerToken)->postJson("/api/bookings/{$bookingId}/payment");
        $paymentRes->assertOk();
        $this->assertArrayHasKey('data', $paymentRes->json());
    }
}


