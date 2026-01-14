<?php

namespace App\Controller;

use App\Entity\Notification;
use App\Repository\NotificationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class NotificationController extends AbstractController
{
    public function userNotifications(int $max, NotificationRepository $notificationRepository): Response
    {
        $user = $this->getUser();

        $notifications = $notificationRepository->findBy(
            ['user' => $user],
            ['id' => 'DESC'],
            $max,
        );

        return $this->render('notification/_notifications.html.twig', [
            'notifications' => $notifications,
        ]);
    }

    #[Route('/notification/{id}/delete', name: 'app_notification_delete')]
    public function delete(Notification $notification, EntityManagerInterface $entityManager, Request $request): Response
    {
        $entityManager->remove($notification);
        $entityManager->flush();

        $referer = $request->headers->get('referer');

        return $this->redirect($referer);
    }
}
