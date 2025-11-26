<?php

namespace App\Repository;

use App\Entity\UserRoom;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class UserRoomRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, UserRoom::class);
    }

    /**
     * Check if a room is reserved between two dates.
     *
     * A reservation overlaps if:
     *   existing.startAt < new.endAt
     *   AND
     *   existing.endAt   > new.startAt
     */
    public function isRoomReserved(
        int $roomId,
        \DateTimeInterface $startAt,
        \DateTimeInterface $endAt,
        ?int $ignoreReservationId = null
    ): bool {
        $qb = $this->createQueryBuilder('ur')
            ->select('COUNT(ur.id)')
            ->where('ur.room = :room')
            ->andWhere('ur.endAt > :startAt')
            ->andWhere('ur.startAt < :endAt')
            ->setParameter('room', $roomId)
            ->setParameter('startAt', $startAt)
            ->setParameter('endAt', $endAt);

        // Optionally ignore a specific reservation (useful when editing)
        if ($ignoreReservationId) {
            $qb->andWhere('ur.id != :ignoreId')
                ->setParameter('ignoreId', $ignoreReservationId);
        }

        return (int) $qb->getQuery()->getSingleScalarResult() > 0;
    }

    /**
     * Return all reservations for a room (optional helper).
     */
    public function findReservationsForRoom(int $roomId): array
    {
        return $this->createQueryBuilder('ur')
            ->where('ur.room = :room')
            ->setParameter('room', $roomId)
            ->orderBy('ur.startAt', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Return future reservations for a user (optional helper).
     */
    public function findFutureReservationsForUser(int $userId): array
    {
        return $this->createQueryBuilder('ur')
            ->where('ur.user = :user')
            ->andWhere('ur.startAt >= :now')
            ->setParameter('user', $userId)
            ->setParameter('now', new \DateTimeImmutable())
            ->orderBy('ur.startAt', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
