<?php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\RoomRepository;

class HotelController extends AbstractController
{
    // #[Route('/')]
    // public function index(Request $request, int $page, string $_format, RoomRepository $rooms): Response
    // {
    //     $allRooms = $rooms->findAll();

    //     return $this->render('index/index.html.twig', ['rooms' => $allRooms]);
    // }
   #[Route('/', name: 'hotel_index')]
    public function index(RoomRepository $rooms): Response
    {
        $allRooms = $rooms->findAll();
        return $this->render('hotel/index.html.twig', ['rooms' => $allRooms]);
    }

}