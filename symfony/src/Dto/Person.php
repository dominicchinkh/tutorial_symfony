<?php

namespace App\Dto;

class Person
{
    public function __construct(
        public readonly string $id,
        public readonly string $name,
    ) {
    }
}
