<?php

namespace App\Enums;

enum UserRole: string
{
    case Agent = 'agent';
    case Customer = 'customer';

    public function label(): string
    {
        return ucfirst($this->value);
    }
}
