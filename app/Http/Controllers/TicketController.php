<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Ticket;
use Illuminate\Http\Request;
use App\Http\Requests\Ticket\TicketStoreRequest;
use App\Http\Requests\Ticket\TicketUpdateRequest;

class TicketController extends Controller
{
    public function store(TicketStoreRequest $request, Event $event)
    {
        if (! $request->user()->hasRole('admin') && $event->created_by !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }
        $data = $request->validated();
        $ticket = $event->tickets()->create($data);
        return response()->json(['data' => $ticket], 201);
    }

    public function update(TicketUpdateRequest $request, Ticket $ticket)
    {
        if (! $request->user()->hasRole('admin') && $ticket->event->created_by !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }
        $data = $request->validated();
        $ticket->update($data);
        return response()->json(['data' => $ticket]);
    }

    public function destroy(Request $request, Ticket $ticket)
    {
        if (! $request->user()->hasRole('admin') && $ticket->event->created_by !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }
        $ticket->delete();
        return response()->json(['message' => 'Deleted']);
    }
}


