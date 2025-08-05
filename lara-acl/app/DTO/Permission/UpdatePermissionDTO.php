<?php

namespace App\DTO\Permission;

class UpdatePermissionDTO
{
    public function __construct(
        public string $id,
        public string $name,
        public ?string $description = '',
    ) {
        //
    }
}