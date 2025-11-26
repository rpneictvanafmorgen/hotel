<?php

namespace App\Controller;

use App\Entity\UserRoom;
use App\Form\UserRoomType;
use App\Repository\UserRoomRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/reservations')]
class UserRoomController extends AbstractController
{
    #[Route('/', name: 'user_room_index', methods: ['GET'])]
    public function index(UserRoomRepository $repo): Response
    {
        return $this->render('user_room/index.html.twig', [
            'user_rooms' => $repo->findAll(),
        ]);
    }

    #[Route('/new', name: 'user_room_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $user_room = new UserRoom();
        $form = $this->createForm(UserRoomType::class, $user_room);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($user_room);
            $em->flush();

            $this->addFlash('success', 'Reservering succesvol toegevoegd!');
            return $this->redirectToRoute('user_room_index');
        }

        return $this->render('user_room/new.html.twig', [
            'form' => $form->createView(),
            'user_room' => $user_room,
        ]);
    }

    #[Route('/{id}', name: 'user_room_show', methods: ['GET'])]
    public function show(UserRoom $user_room): Response
    {
        return $this->render('user_room/show.html.twig', [
            'user_room' => $user_room,
        ]);
    }

    #[Route('/{id}/edit', name: 'user_room_edit', methods: ['GET', 'POST'])]
    public function edit(
        Request $request,
        UserRoom $user_room,
        EntityManagerInterface $em
    ): Response {
        $form = $this->createForm(UserRoomType::class, $user_room);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();

            $this->addFlash('success', 'Reservering bijgewerkt.');
            return $this->redirectToRoute('user_room_index');
        }

        return $this->render('user_room/edit.html.twig', [
            'form' => $form->createView(),
            'user_room' => $user_room,
        ]);
    }

    #[Route('/{id}', name: 'user_room_delete', methods: ['POST'])]
    public function delete(
        Request $request,
        UserRoom $user_room,
        EntityManagerInterface $em
    ): Response {
        if ($this->isCsrfTokenValid('delete'.$user_room->getId(), $request->request->get('_token'))) {
            $em->remove($user_room);
            $em->flush();

            $this->addFlash('success', 'Reservering verwijderd.');
        }

        return $this->redirectToRoute('user_room_index');
    }
}
