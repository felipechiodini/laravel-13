<?php

namespace App\Application;

use App\Domain\User;

interface CreateUserDataLayer
{
    public function store(User $user): void;
}
