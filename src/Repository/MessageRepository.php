<?php

namespace App\Repository;

use App\Entity\Message;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class MessageRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Message::class);
    }

    public function findConversation(User $user1, User $user2): array
    {
        return $this->createQueryBuilder('m')
            ->where('
                (m.sender = :user1 AND m.receiver = :user2)
                OR
                (m.sender = :user2 AND m.receiver = :user1)
            ')
            ->setParameter('user1', $user1)
            ->setParameter('user2', $user2)
            ->orderBy('m.sentDate', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findSideBarContacts(User $currentUser): array
    {
        // On récupère les messages ET les utilisateurs associés en une seule fois
        $messages = $this->createQueryBuilder('m')
            // --- OPTIMISATION ICI ---
            ->leftJoin('m.sender', 's')   // On joint l'expéditeur
            ->leftJoin('m.receiver', 'r') // On joint le receveur
            ->addSelect('s', 'r')         // On dit à Doctrine de charger leurs données TOUT DE SUITE
            // ------------------------
            ->where('m.sender = :user OR m.receiver = :user')
            ->setParameter('user', $currentUser)
            ->orderBy('m.sentDate', 'DESC')
            ->addOrderBy('m.id', 'DESC')
            ->getQuery()
            ->getResult();

        $data = [];
        $seenUserIds = [];

        foreach ($messages as $message) {
            $otherUser = ($message->getSender()->getId() === $currentUser->getId())
                ? $message->getReceiver()
                : $message->getSender();

            if (!in_array($otherUser->getId(), $seenUserIds)) {
                $data[] = [
                    'user' => $otherUser,
                    'lastMessage' => $message,
                ];
                $seenUserIds[] = $otherUser->getId();
            }
        }

        return $data;
    }
}
