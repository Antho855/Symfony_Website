<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\UserType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class UserController extends AbstractController
{
    #[Route('/user/{id<\d+>}', name: 'app_user')]
    public function index(User $user): Response
    {
        if ($this->getUser() !== $user) {
            return $this->redirectToRoute('app_index');
        }
        return $this->render('user/index.html.twig', [
            'user' => $user,
        ]);
    }

    #[Route('/user/{id<\d+>}/update')]
    public function update(
        User $user,
        Request $request,
        EntityManagerInterface $entityManager,
    ): Response {
        if ($this->getUser() !== $user) {
            return $this->redirectToRoute('app_index');
        }
        $form = $this->createForm(UserType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_user', ['id' => $user->getId()]);
        }

        return $this->render('user/update.html.twig', [
            'form' => $form,
            'user' => $user,
        ]);
    }

    #[Route('/user/create')]
    public function create(
        EntityManagerInterface $entityManager,
        Request $request,
    ): Response {
        $contact = new User();
        $form = $this->createForm(UserType::class, $contact);
        $form->handleRequest($request);
        $contact->setRoles(['ROLE_USER']);
        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($contact);
            $entityManager->flush();

            return $this->redirectToRoute('app_user', ['id' => $contact->getId()]);
        }

        return $this->render('user/create.html.twig', [
            'form' => $form,
        ]);
    }
}
