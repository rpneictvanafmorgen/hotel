<?php

namespace App\Twig\Components;

use App\Entity\Room;
use App\Repository\RoomRepository;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\DefaultActionTrait;

#[AsLiveComponent(name: 'room_search')]
final class RoomSearchComponent
{
    use DefaultActionTrait;
 
    #[LiveProp(writable: true)]
    public string $query = '';

    public function __construct(
        private readonly RoomRepository $roomRepository,
    ) {
    }

    /**
     * @return array<Room>
     */
    public function getRooms(): array
    {
        return $this->$roomRepository->findBySearchQuery($this->query);
    }
}
