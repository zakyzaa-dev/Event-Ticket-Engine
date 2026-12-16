<?php

namespace App\Services\Interfaces;

use App\Models\User;

interface IUserEventService
{
    public function createdEvents(User $user);
    public function registeredEvents(User $user);
}
