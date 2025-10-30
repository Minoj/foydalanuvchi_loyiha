<?php

declare(strict_types=1);

namespace App\Component\User;

use App\Entity\User;

class UserFactory
{
    public function create(
        string $fullName,
        string $surName,
        int $age
    ): User
    {
        $user = new User();

        $user->setFullName($fullName);
        $user->setSurName($surName);
        $user->setAge($age);

        return $user;
    }
}
