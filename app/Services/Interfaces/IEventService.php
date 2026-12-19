<?php

namespace App\Services\Interfaces;

use App\Models\Event;
use App\Models\User;

interface IEventService
{
    public function getAllEvents();
    public function createNewEvent(User $user ,array $data);
    public function registerEvent(User $user, int $eventId);
    public function search(string $keyword);
    public function deleteEvents(User $user, Event $event);
}
