<?php

namespace App\Controller;

use App\Entity\Room;
use App\Entity\RoomImage;
use App\Form\RoomType;
use App\Repository\RoomRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class RoomController extends AbstractController
{
    #[Route('/room', name: 'room_index', methods: ['GET'])]
    public function index(RoomRepository $roomRepository): Response
    {
        return $this->render('room/index.html.twig', [
            'rooms' => $roomRepository->findAll(),
        ]);
    }

    #[Route('/room/new', name: 'room_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $room = new Room();
        // $room->addImage(new RoomImage());

        $form = $this->createForm(RoomType::class, $room);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $this->handleImagesUpload($form, $room);

            $em->persist($room);
            $em->flush();

            return $this->redirectToRoute('room_index');
        }

        return $this->render('room/new.html.twig', [
            'room' => $room,
            'form' => $form,
        ]);
    }

    // #[Route('/room/new', name: 'room_new', methods: ['GET', 'POST'])]
    // public function new(Request $request, EntityManagerInterface $em): Response
    // {
    //     $room = new Room();
    //     $form = $this->createForm(RoomType::class, $room);
    //     $form->handleRequest($request);

    //     if ($form->isSubmitted() && $form->isValid()) {

    //         // Handle images
    //         $this->handleImagesUpload($form, $room);

    //         $em->persist($room);
    //         $em->flush();

    //         return $this->redirectToRoute('room_index');
    //     }

    //     return $this->render('room/new.html.twig', [
    //         'room' => $room,
    //         'form' => $form,
    //     ]);
    // }

    #[Route(
        '/room/{id}',
        name: 'room_show',
        requirements: ['id' => '\d+'],
        methods: ['GET']
    )]
    public function show(Room $room): Response
    {
        return $this->render('room/show.html.twig', [
            'room' => $room,
        ]);
    }

    // #[Route(
    //     '/room/{id}/edit',
    //     name: 'room_edit',
    //     requirements: ['id' => '\d+'],
    //     methods: ['GET', 'POST']
    // )]
    // public function edit(Request $request, Room $room, EntityManagerInterface $em): Response
    // {
    //     $form = $this->createForm(RoomType::class, $room);
    //     $form->handleRequest($request);

    //     if ($form->isSubmitted() && $form->isValid()) {

    //         // Handle images
    //         $this->handleImagesUpload($form, $room);

    //         $em->flush();

    //         return $this->redirectToRoute('room_index');
    //     }

    //     return $this->render('room/edit.html.twig', [
    //         'room' => $room,
    //         'form' => $form,
    //     ]);
    // }

    #[Route(
        '/room/{id}/edit',
        name: 'room_edit',
        requirements: ['id' => '\d+'],
        methods: ['GET', 'POST']
    )]
    public function edit(Request $request, Room $room, EntityManagerInterface $em): Response
    { 
        // if ($room->getImages()->isEmpty()) {
        //     $room->addImage(new RoomImage());
        // }

        $form = $this->createForm(RoomType::class, $room);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->handleImagesUpload($form, $room);
            $em->flush();

            return $this->redirectToRoute('room_index');
        }

        return $this->render('room/edit.html.twig', [
            'room' => $room,
            'form' => $form,
        ]);
    }

    #[Route(
        '/room/{id}',
        name: 'room_delete',
        requirements: ['id' => '\d+'],
        methods: ['POST']
    )]
    public function delete(Request $request, Room $room, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete' . $room->getId(), $request->request->get('_token'))) {
            $entityManager->remove($room);
            $entityManager->flush();
        }

        return $this->redirectToRoute('room_index', [], Response::HTTP_SEE_OTHER);
    }

    // private function handleImagesUpload($form, Room $room): void
    // {
    //     /** @var \Symfony\Component\Form\FormInterface $imagesForm */
    //     $imagesForm = $form->get('images');

    //     /** @var RoomImage $image */
    //     foreach ($imagesForm->getData() as $image) {
    //         /** @var UploadedFile|null $uploadedFile */
    //         $uploadedFile = $imagesForm->get((string) array_search($image, $imagesForm->getData(), true))->get('file')->getData();

    //         if ($uploadedFile instanceof UploadedFile) {
    //             // Decide upload directory
    //             $uploadDir = $this->getParameter('kernel.project_dir') . '/public/uploads/rooms';

    //             if (!is_dir($uploadDir)) {
    //                 mkdir($uploadDir, 0777, true);
    //             }

    //             $newFilename = uniqid('room_', true) . '.' . $uploadedFile->guessExtension();
    //             $uploadedFile->move($uploadDir, $newFilename);

    //             $image->setFilename($newFilename);
    //             $image->setRoom($room);
    //             $room->addImage($image);
    //         }
    //     }
    // }

    private function handleImagesUpload($form, Room $room): void
    {
        $imagesForm = $form->get('images');

        foreach ($imagesForm as $imageForm) {
            /** @var UploadedFile|null $uploadedFile */
            $uploadedFile = $imageForm->get('file')->getData();
            /** @var RoomImage $image */
            $image = $imageForm->getData();

            if ($uploadedFile instanceof UploadedFile) {
                $uploadDir = $this->getParameter('kernel.project_dir') . '/public/uploads/rooms';

                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }

                $newFilename = uniqid('room_', true) . '.' . $uploadedFile->guessExtension();
                $uploadedFile->move($uploadDir, $newFilename);

                $image->setFilename($newFilename);
                $image->setRoom($room);
                $room->addImage($image);
            }
        }
    }

}
