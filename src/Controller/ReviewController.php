<?php

namespace App\Controller;

use App\Entity\Review;
use App\Form\ReviewType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ReviewController extends AbstractController
{
    #[Route('/review', name: 'app_review')]
    public function index(): Response
    {
        return $this->render('review/index.html.twig', [
            'controller_name' => 'ReviewController',
        ]);
    }

    #[Route('/review/{id}/update', requirements: ['id' => '\d+'])]
    public function update(
        Review $review,
        Request $request,
        EntityManagerInterface $entityManager,
    ): Response {
        $user = $this->getUser();
        $currentHousing = $review->getReservation()->getHousing();

        $form = $this->createForm(ReviewType::class, $review, [
            'user' => $user,
            'housing' => $currentHousing,
        ]);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute(
                'app_housing_show',
                ['id' => $currentHousing->getId()]
            );
        }

        return $this->render('review/update.html.twig', [
            'form' => $form,
            'review' => $review,
        ]);
    }

    #[Route('/review/create')]
    public function create(): Response
    {
        return $this->render('review/create.html.twig');
    }

    #[Route('/review/{id}/delete', requirements: ['id' => '\d+'])]
    public function delete(
        Review $review,
    ): Response {
        return $this->render('review/delete.html.twig');
    }
}
