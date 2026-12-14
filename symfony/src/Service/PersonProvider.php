<?php

namespace App\Service;

use App\Dto\Person;

/**
 * Stand-in for a repository lookup such as
 * $em->getRepository(Person::class)->findOneBy(['customer' => $user]).
 * Kept in memory so the demo needs no database.
 */
class PersonProvider
{
    private const PEOPLE = [
        'alice' => 'Alice Example',
        'bob'   => 'Bob Example',
    ];

    public function find(?string $id): ?Person
    {
        if ($id === null || !isset(self::PEOPLE[$id])) {
            return null;
        }

        return new Person($id, self::PEOPLE[$id]);
    }
}
