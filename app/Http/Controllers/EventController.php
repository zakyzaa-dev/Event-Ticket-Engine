<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEventRequest;
use App\Http\Resources\EventResource;
use App\Models\Event;
use App\Services\Interfaces\IEventService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class EventController extends Controller
{
    protected IEventService $_eventService;

    public function __construct(IEventService $eser)
    {
        $this->_eventService = $eser;
    }

    public function getAllEvents()
    {
        $events = $this->_eventService->getAllEvents();
        return response()->json([
            'message' => 'Success get all events',
            'events' => EventResource::collection($events),
        ], 200);
    }

    public function eventRegister(Event $event)
    {
        $registeredEvent = $this->_eventService->registerEvent(Auth::user(), $event->id);
        return response()->json([
            'message' => 'Registration successful! Please check your email for details.',
            'registration' => [
                'event_title' => $registeredEvent->title,
                'ticket_code' => $registeredEvent->pivot->ticket_code,
                'registered' => $registeredEvent->pivot->created_at,
            ]
        ], 201);
    }


    public function createNewEvent(StoreEventRequest $request)
    {
        $newEvent = $this->_eventService->createNewEvent(Auth::user(), $request->validated());
        return response()->json([
            'message' => 'Success created new event',
            'event' => new EventResource($newEvent)
        ], 201);
    }

    public function search(Request $request)
    {
        $keyword = $request->input('q');
        $search = $this->_eventService->search($keyword);
        return response()->json([
            'message' => "Success search events",
            'event' => EventResource::collection($search),
        ], 200);
    }

    public function deleteEvents(Event $event)
    {
        $this->_eventService->deleteEvents(Auth::user(), $event);

        return response()->json([
            'message' => "Success deleted event",
        ], 200);
    }
}
