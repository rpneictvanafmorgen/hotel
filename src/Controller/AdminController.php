<?php

namespace App\Controller;

use App\Repository\UserRepository;
use App\Repository\RoomRepository;
use App\Repository\UserRoomRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class AdminController extends AbstractController
{
    #[Route('/admin', name: 'admin_index', methods: ['GET'])]
    public function index(
        UserRepository $userRepository,
        RoomRepository $roomRepository,
        UserRoomRepository $userRoomRepository
    ): Response {
        $userCount = $userRepository->count([]);
        $roomCount = $roomRepository->count([]);
        $reservationCount = $userRoomRepository->count([]);

        // Optional: show last 5 reservations
        $latestReservations = $userRoomRepository->findBy([], ['id' => 'DESC'], 5);

        return $this->render('admin/index.html.twig', [
            'user_count'          => $userCount,
            'room_count'          => $roomCount,
            'reservation_count'   => $reservationCount,
            'latest_reservations' => $latestReservations,
        ]);
    }
}
