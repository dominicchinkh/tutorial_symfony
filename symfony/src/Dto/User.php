<?php

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Serializer\Attribute\Groups;

/**
 * Note on groups: #[Groups] and #[Assert\*(groups: ...)] are different things
 * that happen to share the same group names.
 *
 * - #[Groups([...])] is a Serializer attribute. It controls which properties
 *   get normalized or denormalized. If you pass groups: ['user:create'] in the
 *   serializer context, only properties tagged with that group are read or
 *   written. It has no effect on validation.
 *
 * - #[Assert\NotBlank(groups: [...])] is a Validator attribute. Its groups
 *   option decides when that constraint runs. The validator only runs
 *   constraints whose groups match the groups you pass to validate(). For
 *   example, $validator->validate($dto, groups: ['user:create']). It ignores
 *   the serializer's #[Groups] entirely.
 */
class User
{
    public function __construct(

        #[Groups(['user:create', 'user:retrieve', 'user:update', 'user:delete'])]
        #[Assert\NotBlank(groups: ['Default', 'user:create', 'user:update'])]
        public string $firstName,

        #[Groups(['user:create', 'user:retrieve', 'user:update', 'user:delete'])]
        #[Assert\NotBlank(groups: ['Default', 'user:create', 'user:update'])]
        public string $lastName,

        #[Groups(['user:create', 'user:retrieve', 'user:update'])]
        #[Assert\GreaterThan(0, groups: ['Default', 'user:create', 'user:update'])]
        public int $age,

        #[Groups(['user:create', 'user:retrieve', 'user:update'])]
        #[Assert\Choice(choices: ['admin', 'user', 'guest'], groups: ['Default', 'user:create', 'user:update'])]
        public string $type = 'user',
    ) {
    }
}
