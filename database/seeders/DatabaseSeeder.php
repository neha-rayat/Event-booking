<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Event;
use App\Models\Payment;
use App\Models\Ticket;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed roles and permissions first
        $this->call(RolePermissionSeeder::class);

        // Users
        $admins = User::factory(2)->create();
        foreach ($admins as $admin) {
            $admin->assignRole('admin');
        }

        $organizers = User::factory(3)->create();
        foreach ($organizers as $organizer) {
            $organizer->assignRole('organizer');
        }

        $customers = User::factory(10)->create();
        foreach ($customers as $customer) {
            $customer->assignRole('customer');
        }

        // Events
        $events = collect();
        foreach ($organizers as $organizer) {
            $events = $events->merge(Event::factory(2)->create([
                'created_by' => $organizer->id,
            ]));
        }

        // Ensure at least 5 events total
        if ($events->count() < 5) {
            $events = $events->merge(Event::factory(5 - $events->count())->create([
                'created_by' => $organizers->random()->id,
            ]));
        }

        // Tickets (approx 15)
        $tickets = collect();
        foreach ($events as $event) {
            $tickets = $tickets->merge(Ticket::factory(3)->create([
                'event_id' => $event->id,
            ]));
        }

        // Bookings (approx 20) with optional payments
        $bookings = collect();
        foreach ($customers as $customer) {
            $count = rand(1, 3);
            for ($i = 0; $i < $count; $i++) {
                $ticket = $tickets->random();
                $booking = Booking::factory()->create([
                    'user_id' => $customer->id,
                    'ticket_id' => $ticket->id,
                    'quantity' => rand(1, 3),
                    'status' => 'confirmed',
                ]);
                $bookings->push($booking);

                Payment::factory()->create([
                    'booking_id' => $booking->id,
                    'amount' => $ticket->price * $booking->quantity,
                    'status' => 'success',
                ]);
            }
        }
    }
}
