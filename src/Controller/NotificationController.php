<?php

namespace App\Controller;

use App\Repository\NotificationRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class NotificationController extends AbstractController
{
    #[Route('/notification', name: 'app_notification')]
    public function userNotifications(NotificationRepository $notificationRepository): Response
    {
        $user = $this->getUser();

        $notifications = $notificationRepository->findBy(
            ['user' => $user],
            ['id' => 'DESC'],
        );

        return $this->render('notification/_menu.html.twig', [
            'notifications' => $notifications
        ]);
    }
}
