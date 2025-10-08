<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use App\Http\Requests\Event\EventStoreRequest;
use App\Http\Requests\Event\EventUpdateRequest;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $cacheKey = 'events:list:' . md5(json_encode($request->only(['location','search','from','to','page'])));
        $events = cache()->remember($cacheKey, now()->addMinutes(5), function () use ($request) {
            $query = Event::query()
            ->with('tickets')
            ->when($request->filled('location'), fn ($q) => $q->where('location', 'like', "%{$request->location}%"))
            ->when($request->filled('search'), fn ($q) => $q->where('title', 'like', "%{$request->search}%"))
            ->when($request->filled('from') || $request->filled('to'), function ($q) use ($request) {
                if ($request->filled('from')) $q->whereDate('date', '>=', $request->from);
                if ($request->filled('to')) $q->whereDate('date', '<=', $request->to);
            })
            ->orderBy('date');
            return $query->paginate(10);
        });
        return response()->json(['data' => $events]);
    }

    public function show(Event $event)
    {
        $event->load('tickets');
        return response()->json(['data' => $event]);
    }

    public function store(EventStoreRequest $request)
    {
        $data = $request->validated();
        $event = Event::create($data + ['created_by' => $request->user()->id]);
        return response()->json(['data' => $event], 201);
    }

    public function update(EventUpdateRequest $request, Event $event)
    {
        if (! $request->user()->hasRole('admin') && $event->created_by !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }
        $data = $request->validated();
        $event->update($data);
        return response()->json(['data' => $event]);
    }

    public function destroy(Request $request, Event $event)
    {
        if (! $request->user()->hasRole('admin') && $event->created_by !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }
        $event->delete();
        return response()->json(['message' => 'Deleted']);
    }
}


