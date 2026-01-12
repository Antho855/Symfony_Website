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
        /** @var User $currentUser */
        $currentUser = $this->getUser();

        $contactsData = $messageRepository->findSideBarContacts($currentUser);

        if ($selectedUser) {
            $alreadyInContacts = false;
            foreach ($contactsData as $data) {
                if ($data['user']->getId() === $selectedUser->getId()) {
                    $alreadyInContacts = true;
                    break;
                }
            }

            if (!$alreadyInContacts && $selectedUser->getId() !== $currentUser->getId()) {
                array_unshift($contactsData, [
                    'user' => $selectedUser,
                    'lastMessage' => null,
                ]);
            }
        }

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
            'contactsData' => $contactsData,
            'selectedUser' => $selectedUser,
            'messages' => $messages,
            'form' => $formView,
        ]);
    }

    public function recentMessages(int $max = 3, MessageRepository $messageRepository): Response
    {
        /** @var User $currentUser */
        $currentUser = $this->getUser();

        if (!$currentUser) {
            return new Response();
        }

        $contactsData = $messageRepository->findSideBarContacts($currentUser);
        $previewData = array_slice($contactsData, 0, $max);

        return $this->render('messaging/_menu_preview.html.twig', [
            'contactsData' => $previewData,
        ]);
    }
}
