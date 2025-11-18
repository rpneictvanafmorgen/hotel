<?php
namespace App\Controller\Admin;

use App\Entity\Room;
use App\Form\RoomType;
use App\Repository\RoomRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\SubmitButton;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class RoomController extends AbstractController
{
    #[Route('/rooms', name: 'admin_room_index', methods: ['GET'])]
    public function index(    
        RoomRepository $rooms,
    ): Response {
        $allRooms = $rooms->findAll();

        return $this->render('admin/room/index.html.twig', ['rooms' => $allRooms]);
    }

    #[Route('/rooms/{id:room}', name: 'admin_room_show', requirements: ['id' => Requirement::POSITIVE_INT], methods: ['GET'])]
    public function show(Room $room): Response
    {
        return $this->render('admin/room/show.html.twig', [
            'room' => $room,
        ]);
    }
 
    #[Route('/rooms/new', name: 'admin_room_new', methods: ['GET', 'POST'])]
    public function new(       
        Request $request,
        EntityManagerInterface $entityManager,
    ): Response {
        $room = new Room();

        $form = $this->createForm(RoomType::class, $room)
            ->add('saveAndCreateNew', SubmitType::class)
        ;

        $form->handleRequest($request);
    
        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($room);
            $entityManager->flush();           
            $this->addFlash('success', 'post.created_successfully');

            /** @var SubmitButton $submit */
            $submit = $form->get('saveAndCreateNew');

            if ($submit->isClicked()) {
                return $this->redirectToRoute('admin_room_new', [], Response::HTTP_SEE_OTHER);
            }

            return $this->redirectToRoute('admin_room_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('admin/room/new.html.twig', [
            'room' => $room,
            'form' => $form,
        ]);
    }

     #[Route('/rooms/{id:room}/edit', name: 'admin_room_edit', requirements: ['id' => Requirement::POSITIVE_INT], methods: ['GET', 'POST'])]
    public function edit(Request $request, Room $room, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(RoomType::class, $room);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            $this->addFlash('success', 'post.updated_successfully');

            return $this->redirectToRoute('admin_room_edit', ['id' => $room->getId()], Response::HTTP_SEE_OTHER);
        }

        return $this->render('admin/room/edit.html.twig', [
            'room' => $room,
            'form' => $form,
        ]);
    }
 
    #[Route('/rooms/{id:room}/delete', name: 'admin_room_delete', requirements: ['id' => Requirement::POSITIVE_INT], methods: ['POST'])]
    // #[IsGranted('delete', subject: 'room')]
    public function delete(Request $request, Room $room, EntityManagerInterface $entityManager): Response
    {
        /** @var string|null $token */
        $token = $request->getPayload()->get('token');

        if (!$this->isCsrfTokenValid('delete', $token)) {
            return $this->redirectToRoute('admin_room_index', [], Response::HTTP_SEE_OTHER);
        }       

        $entityManager->remove($room);
        $entityManager->flush();

        $this->addFlash('success', 'post.deleted_successfully');

        return $this->redirectToRoute('admin_room_index', [], Response::HTTP_SEE_OTHER);
    }
}
