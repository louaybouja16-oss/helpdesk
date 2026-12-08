<?php

namespace App\Contract;

use App\Entity\User;

interface AssignableInterface
{
    public function assignTo(User $user): void;

    public function getAssignee(): ?User;
}
