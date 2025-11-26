<?php

namespace App\Validator;

use App\Entity\UserRoom;
use App\Repository\UserRoomRepository;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;

class UserRoomOverlapValidator extends ConstraintValidator
{
    public function __construct(private UserRoomRepository $repo)
    {
    }

    public function validate($value, Constraint $constraint)
    {
        /* @var UserRoom $reservation */
        $reservation = $value;

        if (!$reservation instanceof UserRoom) {
            return;
        }

        // Don't validate without required fields
        if (!$reservation->getRoom() || !$reservation->getStartAt() || !$reservation->getEndAt()) {
            return;
        }

        $exists = $this->repo->isRoomReserved(
            $reservation->getRoom()->getId(),
            $reservation->getStartAt(),
            $reservation->getEndAt(),
            $reservation->getId()     // so editing doesn't collide with itself
        );

        if ($exists) {
            $this->context->buildViolation($constraint->message)
                ->atPath('startAt')
                ->addViolation();
        }
    }
}
