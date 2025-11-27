<?php

namespace App\Controller;

use App\Entity\Room;
use App\Entity\UserRoom;
use App\Repository\RoomRepository;
use App\Repository\UserRoomRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

use Mailtrap\MailtrapClient;
use Mailtrap\Mime\MailtrapEmail;
use Mailtrap\Helper\ResponseHelper;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mailer\Transport\TransportInterface;


class HotelController extends AbstractController
{
    // use mailtrap instead of the default mailer
    private $useMailtrap = true;

    #[Route('/', name: 'hotel_index', methods: ['GET'])]
    public function homepage(RoomRepository $roomRepository): Response
    {
        $rooms = $roomRepository->createQueryBuilder('r')
            ->orderBy('r.name', 'ASC')
            ->getQuery()
            ->getResult();

        return $this->render('hotel/index.html.twig', [
            'rooms' => $rooms,
        ]);
    }

    #[Route('/rooms', name: 'hotel_rooms', methods: ['GET'])]
    public function rooms(
        Request $request,
        RoomRepository $roomRepository,
        UserRoomRepository $userRoomRepository
    ): Response {
        $fromRaw = $request->query->get('from_date');
        $toRaw = $request->query->get('to_date');

        $fromDate = $fromRaw ? \DateTimeImmutable::createFromFormat('Y-m-d', $fromRaw) : null;
        $toDate = $toRaw ? \DateTimeImmutable::createFromFormat('Y-m-d', $toRaw) : null;

        $rooms = $roomRepository->createQueryBuilder('r')
            ->orderBy('r.name', 'ASC')
            ->getQuery()
            ->getResult();

        if ($fromDate && $toDate && $toDate > $fromDate) {
            $rooms = array_filter($rooms, function ($room) use ($userRoomRepository, $fromDate, $toDate) {
                return !$userRoomRepository->isRoomReserved($room->getId(), $fromDate, $toDate);
            });
        }

        return $this->render('hotel/rooms.html.twig', [
            'rooms' => $rooms,
            'from_date' => $fromRaw,
            'to_date' => $toRaw,
        ]);
    }

    #[Route('/search-available-rooms', name: 'hotel_search_available_rooms', methods: ['GET'])]
    public function searchAvailableRooms(
        Request $request,
        RoomRepository $roomRepository,
        UserRoomRepository $userRoomRepository
    ): JsonResponse {
        $fromRaw = $request->query->get('from_date');
        $toRaw = $request->query->get('to_date');

        if (!$fromRaw || !$toRaw) {
            return new JsonResponse(['roomIds' => []]);
        }

        $fromDate = \DateTimeImmutable::createFromFormat('Y-m-d', $fromRaw);
        $toDate = \DateTimeImmutable::createFromFormat('Y-m-d', $toRaw);

        if (!$fromDate || !$toDate || $toDate <= $fromDate) {
            return new JsonResponse(['roomIds' => []]);
        }

        $rooms = $roomRepository->createQueryBuilder('r')
            ->orderBy('r.name', 'ASC')
            ->getQuery()
            ->getResult();

        $availableIds = [];

        /** @var Room $room */
        foreach ($rooms as $room) {
            $isReserved = $userRoomRepository->isRoomReserved(
                $room->getId(),
                $fromDate,
                $toDate
            );

            if (!$isReserved) {
                $availableIds[] = $room->getId();
            }
        }

        return new JsonResponse(['roomIds' => $availableIds]);
    }

    // #[Route('/room/{id}', name: 'hotel_room_show', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    // public function roomShow(
    //     Room $room,
    //     Request $request,
    //     EntityManagerInterface $em,
    //     UserRoomRepository $userRoomRepository
    // ): Response {
    //     $errors = [];

    //     if ($request->isMethod('POST')) {

    //         if (!$this->getUser()) {
    //             $this->addFlash('danger', 'Je moet ingelogd zijn om een kamer te reserveren.');
    //             return $this->redirectToRoute('login');
    //         }

    //         if (!$this->isCsrfTokenValid('book_room_' . $room->getId(), $request->request->get('_token'))) {
    //             $errors[] = 'Ongeldige formulierbeveiliging. Probeer het opnieuw.';
    //         } else {
    //             $startAtRaw = $request->request->get('start_date');
    //             $endAtRaw = $request->request->get('end_date');

    //             $startAt = \DateTimeImmutable::createFromFormat('Y-m-d', $startAtRaw ?: '');
    //             $endAt = \DateTimeImmutable::createFromFormat('Y-m-d', $endAtRaw ?: '');

    //             if (!$startAt || !$endAt) {
    //                 $errors[] = 'Vul geldige datums in.';
    //             } elseif ($endAt <= $startAt) {
    //                 $errors[] = 'De vertrekdatum moet na de aankomstdatum liggen.';
    //             }

    //             if (
    //                 !$errors && $userRoomRepository->isRoomReserved(
    //                     $room->getId(),
    //                     $startAt,
    //                     $endAt
    //                 )
    //             ) {
    //                 $errors[] = 'Deze kamer is in deze periode al gereserveerd.';
    //             }

    //             if (!$errors) {
    //                 $reservation = new UserRoom();
    //                 $reservation->setRoom($room);
    //                 $reservation->setUser($this->getUser());
    //                 $reservation->setStartAt($startAt);
    //                 $reservation->setEndAt($endAt);

    //                 $em->persist($reservation);
    //                 $em->flush();

    //                 $this->addFlash('success', 'Je reservering is succesvol aangemaakt!');
    //                 return $this->redirectToRoute('hotel_reservations');
    //             }
    //         }
    //     }

    //     return $this->render('hotel/room_show.html.twig', [
    //         'room' => $room,
    //         'errors' => $errors,
    //     ]);
    // }

    #[Route('/room/{id}', name: 'hotel_room_show', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function roomShow(
        Room $room,
        Request $request,
        EntityManagerInterface $em,
        UserRoomRepository $userRoomRepository,
        MailerInterface $mailer,
        TransportInterface $transport
    ): Response {
        $errors = [];

        if ($request->isMethod('POST')) {

            if (!$this->getUser()) {
                $this->addFlash('danger', 'Je moet ingelogd zijn om een kamer te reserveren.');
                return $this->redirectToRoute('login');
            }

            if (!$this->isCsrfTokenValid('book_room_' . $room->getId(), $request->request->get('_token'))) {
                $errors[] = 'Ongeldige formulierbeveiliging. Probeer het opnieuw.';
            } else {
                $startAtRaw = $request->request->get('start_date');
                $endAtRaw = $request->request->get('end_date');

                $startAt = \DateTimeImmutable::createFromFormat('Y-m-d', $startAtRaw ?: '');
                $endAt = \DateTimeImmutable::createFromFormat('Y-m-d', $endAtRaw ?: '');

                if (!$startAt || !$endAt) {
                    $errors[] = 'Vul geldige datums in.';
                } elseif ($endAt <= $startAt) {
                    $errors[] = 'De vertrekdatum moet na de aankomstdatum liggen.';
                }

                if (
                    !$errors && $userRoomRepository->isRoomReserved(
                        $room->getId(),
                        $startAt,
                        $endAt
                    )
                ) {
                    $errors[] = 'Deze kamer is in deze periode al gereserveerd.';
                }

                if (!$errors) {
                    $reservation = new UserRoom();
                    $reservation->setRoom($room);
                    $reservation->setUser($this->getUser());
                    $reservation->setStartAt($startAt);
                    $reservation->setEndAt($endAt);

                    $em->persist($reservation);
                    $em->flush();

                    $email = (new Email())
                        ->from('no-reply@void-stuff.com')
                        ->to($this->getUser()->getEmail())
                        ->subject('Bevestiging van uw reservering')
                        ->html(
                            $this->renderView('emails/reservation_confirmation.html.twig', [
                                'reservation' => $reservation,
                                'room' => $room,
                                'user' => $this->getUser(),
                            ])
                        );

                    if($this->useMailtrap) {
                        $transport->send($email);
                    }else {
                        $mailer->send($email);
                    }                                      

                    $this->addFlash('success', 'Je reservering is succesvol aangemaakt! Een bevestiging is naar je e-mailadres gestuurd.');
                    return $this->redirectToRoute('hotel_reservations');
                }
            }
        }

        return $this->render('hotel/room_show.html.twig', [
            'room' => $room,
            'errors' => $errors,
        ]);
    }

    #[Route('/my-reservations', name: 'hotel_reservations', methods: ['GET'])]
    public function myReservations(UserRoomRepository $userRoomRepository): Response
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        $reservations = $userRoomRepository->findBy(
            ['user' => $this->getUser()],
            ['startAt' => 'DESC']
        );

        return $this->render('hotel/my_reservations.html.twig', [
            'user_rooms' => $reservations,
        ]);
    }
}
