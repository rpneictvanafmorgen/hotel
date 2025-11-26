<?php

namespace App\Validator;

use Symfony\Component\Validator\Constraint;

#[\Attribute]
class UserRoomOverlap extends Constraint
{
    public string $message = 'Deze kamer is al gereserveerd in deze periode.';

    public function getTargets(): string
    {
        return self::CLASS_CONSTRAINT;
    }

    public function validatedBy(): string
    {
        return UserRoomOverlapValidator::class;
    }
}
