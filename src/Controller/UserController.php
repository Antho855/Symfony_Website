<?php

namespace App\Controller;

use App\Entity\Notification;
use App\Entity\User;
use App\Form\UserType;
use App\Repository\ReviewRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Psy\Readline\Hoa\FileException;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\String\Slugger\SluggerInterface;

final class UserController extends AbstractController
{
    #[Route('/user/{id<\d+>}', name: 'app_user')]
    public function index(int $id, UserRepository $userRepository,ReviewRepository $reviewRepository): Response
    {
        $user = $userRepository->findOneUser($id);
        $reviews = $reviewRepository->findReviewsByUser($user);
        if (!$user) {
            throw $this->createNotFoundException('Utilisateur non trouvé');
        }
        return $this->render('user/index.html.twig', [
            'user' => $user,
            'reviews' => $reviews,
        ]);
    }

    #[Route('/user/{id<\d+>}/update')]
    public function update(
        User $user,
        Request $request,
        EntityManagerInterface $entityManager,
        SluggerInterface $slugger,
        UserPasswordHasherInterface $hasher,
    ): Response {
        if ($this->getUser() !== $user) {
            return $this->redirectToRoute('app_index');
        }
        $form = $this->createForm(UserType::class, $user);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $plainPassword = $form->get('plainPassword')->getData();
            if ($plainPassword) {
                $user->setPassword($hasher->hashPassword($user, $plainPassword));
            }
            $avatar = $form->get('avatarFile')->getData();
            if ($avatar) {
                $avatarName = pathinfo($avatar->getClientOriginalName(), PATHINFO_FILENAME);
                $avatarName = $slugger->slug($avatarName);
                $avatarName = $avatarName.'-'.uniqid().'.'.$avatar->guessExtension();
                try {
                    $avatar->move($this->getParameter('avatars_dir'), $avatarName);
                } catch (FileException $e) {
                }
                $user->setAvatarName($avatarName);
            }
            $notification = new Notification();
            $notification->setTitle('Profil CoLive mis à jour');
            $notification->setMessage('Les informations de votre profil ont bien été modifiées !');
            $notification->setUser($user);
            $entityManager->persist($notification);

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
        UserPasswordHasherInterface $hasher,
        SluggerInterface $slugger,
    ): Response {
        $user = new User();
        $form = $this->createForm(UserType::class, $user, [
            'validation_groups' => ['Default', 'creation'],
        ]);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $plainPassword = $form->get('plainPassword')->getData();
            $user->setPassword($hasher->hashPassword($user, $plainPassword));
            $avatar = $form->get('avatarFile')->getData();
            if ($avatar) {
                $avatarName = pathinfo($avatar->getClientOriginalName(), PATHINFO_FILENAME);
                $avatarName = $slugger->slug($avatarName);
                $avatarName = $avatarName.'-'.uniqid().'.'.$avatar->guessExtension();
                try {
                    $avatar->move($this->getParameter('avatars_dir'), $avatarName);
                } catch (FileException $e) {
                }
                $user->setAvatarName($avatarName);
            }
            $user->setRoles(['ROLE_USER']);
            $entityManager->persist($user);

            $notification = new Notification();
            $notification->setTitle('Bienvenue sur CoLive');
            $notification->setMessage('Votre profil a bien été créé, vous pouvez désormais réserver ou proposer un logement !');
            $notification->setUser($user);
            $entityManager->persist($notification);

            $entityManager->flush();

            return $this->redirectToRoute('app_user', ['id' => $user->getId()]);
        }

        return $this->render('user/create.html.twig', [
            'form' => $form,
        ]);
    }
}
