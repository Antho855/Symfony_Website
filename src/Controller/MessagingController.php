<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Message;
use App\Entity\User;
use App\Form\MessageType;
use App\Repository\MessageRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
final class MessagingController extends AbstractController
{
    #[Route('/messaging/{id<\d+>?}', name: 'app_messaging')]
    public function index(
        ?User $selectedUser,
        Request $request,
        EntityManagerInterface $entityManager,
        MessageRepository $messageRepository,
        UserRepository $userRepository,
    ): Response {
        $currentUser = $this->getUser();

        $contacts = $userRepository->findAll();

        $messages = [];
        $formView = null;

        if ($selectedUser) {
            if ($selectedUser->getId() === $currentUser->getId()) {
                return $this->redirectToRoute('app_messaging');
            }

            $message = new Message();
            $form = $this->createForm(MessageType::class, $message);
            $form->handleRequest($request);

            if ($form->isSubmitted() && $form->isValid()) {
                $message->setSender($currentUser);
                $message->setReceiver($selectedUser);
                $message->setSentDate(new \DateTime());
                $message->setStatus('sent');
                $entityManager->persist($message);
                $entityManager->flush();

                return $this->redirectToRoute('app_messaging', ['id' => $selectedUser->getId()]);
            }

            $formView = $form->createView();
            $messages = $messageRepository->findConversation($currentUser, $selectedUser);
        }

        return $this->render('messaging/index.html.twig', [
            'contacts' => $contacts,
            'selectedUser' => $selectedUser,
            'messages' => $messages,
            'form' => $formView,
        ]);
    }

    public function recentMessages(int $max = 3, UserRepository $userRepository): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser) {
            return new Response();
        }

        $allUsers = $userRepository->findAll();
        $contacts = array_filter($allUsers, function (User $u) use ($currentUser) {
            return $u->getId() !== $currentUser->getId();
        });

        $previewContacts = array_slice($contacts, 0, $max);

        return $this->render('messaging/_menu_preview.html.twig', [
            'contacts' => $previewContacts,
        ]);
    }
}
