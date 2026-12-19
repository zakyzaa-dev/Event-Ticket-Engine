<?php

namespace App\Services\Implementations;

use App\Exceptions\EventException;
use App\Models\Event;
use App\Models\User;
use App\Services\Interfaces\IUserEventService;
use Override;

class UserEventService implements IUserEventService
{
    #[Override]
    public function createdEvents(User $user)
    {
        return $user->createdEvents()->with('participants')->get();
    }

    #[Override]
    public function registeredEvents(User $user)
    {
        return $user->registeredEvents()->get();
    }

    #[Override]
    public function cancelRegistration(User $user, Event $event)
    {
        $isRegistered = $user->registeredEvents()->where('event_id', $event->id)->exists();

        if (!$isRegistered) {
            throw new EventException(
                message: "Failed to cancel registration",
                reason: "You are not registered to this event",
                code: 422
            );
        }

        $event->increment('available_slots');
        $user->registeredEvents()->detach($event->id);
    }

    #[Override]
    public function stats(User $user)
    {
        return [
            'total_created_events' => $user->createdEvents()->count(),
            'total_registered_events' => $user->registeredEvents()->count(),
        ];
    }
}
