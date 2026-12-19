<?php

namespace App\Services\Implementations;

use App\Exceptions\EventException;
use App\Http\Resources\EventResource;
use App\Mail\EventRegisteredMail;
use App\Models\Event;
use App\Models\User;
use App\Services\Interfaces\IEventService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Override;

class EventService implements IEventService
{
    // Service method to get all events existed
    #[Override]
    public function getAllEvents()
    {
        $events = Event::take(10)->with('creator')->get();
        return $events;
    }

    // create new events
    #[Override]
    public function createNewEvent(User $user, array $data)
    {
        $createNewEvent = $user->createdEvents()->create([
            'title' => $data['title'],
            'slug' => $data['slug'],
            'description' => $data['description'],
            'max_capacity' => $data['max_capacity'],
            'available_slots' => $data['max_capacity'],
            'allowed_domains' => $data['allowed_domains']
        ]);

        Log::info("$user->name membuat event baru!", [
            'user_id' => $user->id,
            'event_name' => $createNewEvent->title,
            'created_at' => $createNewEvent->created_at
        ]);
        return $createNewEvent;
    }

    // generating random ticket code
    public function codeTicket()
    {
        return "EVT-" . Str::upper(Str::random(5));
    }

    // register to an event
    #[Override]
    public function registerEvent(User $user, int $eventId)
    {
        $registeredEvent =  DB::transaction(function () use ($user, $eventId){
            $event = Event::where('id', $eventId)->lockForUpdate()->first();

            if (!$event){
                throw new EventException(
                    message: "Not found",
                    reason: "Can't find event",
                    code: 404
                );
            }

            if ($user->id === $event->creator_id){
                throw new EventException(
                    message: "Failed to register",
                    reason: "You cannot register for your own event",
                    code: 400
                );
            }

            if (!empty($event->allowed_domains)){
                $userDomain = Str::after($user->email, '@');

                if (!in_array($userDomain, $event->allowed_domains)){
                    throw new EventException(
                        message: "Forbidden access",
                        reason: "Email domain not allowed for this event",
                        code: 403
                    );
                };
            }

            $isRegistered = $user->registeredEvents()->where('event_id', $event->id)->exists();
            if ($isRegistered){
                throw new EventException(
                    message: "Failed to register",
                    reason: "You have already registered for this event",
                    code: 422
                );
            };

            if ($event->available_slots == 0){
                throw new EventException(
                    message: "Event quota is full",
                    reason: "Quota limit reached",
                    code: 422);
            }

            $ticketCode = $this->codeTicket();
            $user->registeredEvents()->attach($event->id, [
                'ticket_code' => $ticketCode,
            ]);

            $event->decrement('available_slots');

            return $user->registeredEvents()->where('event_id', $event->id)->first();
        });

        try {
            Mail::to($user->email)->queue(
                new EventRegisteredMail(
                    username: $user->name,
                    eventName: $registeredEvent->title,
                    ticketCode: $registeredEvent->pivot->ticket_code,
                    registeredAt: Carbon::parse($registeredEvent->pivot->registered_at)->format('Y-m-d H:i:s'),
                )
            );
        } catch (\Throwable $e) {
            Log::error('DEBUG EMAIL - Gagal terkirim', [
                'error_class' => get_class($e),
                'error_message' => $e->getMessage(),
                'file' => $e->getFile() . ':' . $e->getLine(),
            ]);
        }

        return $registeredEvent;
    }

    public function search(?string $keyword)
    {
        return Event::when($keyword, fn ($q) => $q->where('title', 'like', "%{$keyword}%"))
        ->get();
    }

    #[Override]
    public function deleteEvents(User $user, Event $event)
    {
        if ($user->id !== $event->creator_id) {
            throw new EventException(
                message: "Failed to delete event",
                reason: "You are not the organizer of this event",
                code: 403
            );
        }

        $event->delete();
    }
}
