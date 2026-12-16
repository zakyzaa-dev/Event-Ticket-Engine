<?php

namespace App\Http\Controllers;

use App\Http\Resources\EventResource;
use App\Models\Event;
use App\Services\Interfaces\IUserEventService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserEventController extends Controller
{
    protected IUserEventService $_userEventService;

    public function __construct(IUserEventService $ues)
    {
        $this->_userEventService = $ues;
    }

    public function createdEvents(Request $req)
    {
        $created = $this->_userEventService->createdEvents(Auth::user());
        return response()->json([
            'message' => 'Success get user created events',
            'events' => EventResource::collection($created)
        ], 200);
    }

    public function registeredEvents(Request $request)
    {
        $registered = $this->_userEventService->registeredEvents(Auth::user());
        return response()->json([
            'message' => 'Success get user registered events',
            'events' => EventResource::collection($registered),
        ], 200);
    }

    public function cancelRegistration(Request $request, Event $event)
    {
        $this->_userEventService->cancelRegistration(Auth::user(), $event);

        return response()->json([
            'message' => 'Event registration cancelled successfully',
        ], 200);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
