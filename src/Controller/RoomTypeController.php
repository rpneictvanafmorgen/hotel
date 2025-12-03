<?php

namespace App\Controller;

use App\Entity\RoomType;
use App\Form\RoomTypeType;
use App\Repository\RoomTypeRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/room-types')]
class RoomTypeController extends AbstractController
{
    #[Route('/', name: 'room_type_index', methods: ['GET'])]
    public function index(RoomTypeRepository $repo): Response
    {
        return $this->render('room_type/index.html.twig', [
            'room_types' => $repo->findBy([], ['id' => 'ASC']),
        ]);
    }

    #[Route('/new', name: 'room_type_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $roomType = new RoomType();
        $form = $this->createForm(RoomTypeType::class, $roomType);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($roomType);
            $em->flush();

            $this->addFlash('success', 'Kamertype succesvol aangemaakt.');
            return $this->redirectToRoute('room_type_index');
        }

        return $this->render('room_type/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}', name: 'room_type_show', methods: ['GET'])]
    public function show(RoomType $roomType): Response
    {
        return $this->render('room_type/show.html.twig', [
            'room_type' => $roomType,
        ]);
    }

    #[Route('/{id}/edit', name: 'room_type_edit', methods: ['GET', 'POST'])]
    public function edit(
        Request $request,
        RoomType $roomType,
        EntityManagerInterface $em
    ): Response {
        $form = $this->createForm(RoomTypeType::class, $roomType);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();

            $this->addFlash('success', 'Kamertype bijgewerkt.');
            return $this->redirectToRoute('room_type_index');
        }

        return $this->render('room_type/edit.html.twig', [
            'form' => $form->createView(),
            'room_type' => $roomType,
        ]);
    }

    #[Route('/{id}', name: 'room_type_delete', methods: ['POST'])]
    public function delete(
        Request $request,
        RoomType $roomType,
        EntityManagerInterface $em
    ): Response {
        if ($this->isCsrfTokenValid('delete' . $roomType->getId(), $request->request->get('_token'))) {
            $em->remove($roomType);
            $em->flush();
            $this->addFlash('success', 'Kamertype verwijderd.');
        }

        return $this->redirectToRoute('room_type_index');
    }
}
