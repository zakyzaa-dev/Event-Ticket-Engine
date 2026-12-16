<?php

namespace App\Services\Implementations;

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
}
