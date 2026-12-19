<?php

namespace App\Services\Interfaces;

use App\Models\Event;
use App\Models\User;

interface IUserEventService
{
    public function createdEvents(User $user);
    public function registeredEvents(User $user);
    public function cancelRegistration(User $user, Event $event);
    public function stats(User $user);
}
