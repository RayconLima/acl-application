<?php

namespace App\DTO\Permission;

class CreatePermissionDTO
{
    public function __construct(
        public string $name,
        public ?string $description = '',
    ) {
        //
    }
}