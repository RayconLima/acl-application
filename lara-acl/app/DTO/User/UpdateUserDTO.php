<?php

namespace App\DTO\User;

class UpdateUserDTO
{
    public function __construct(
        public string $id,
        public string $name,
        public ?string $password = null,
    ) {
        //
    }
}