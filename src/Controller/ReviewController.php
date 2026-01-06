<?php

namespace App\Controller;

use App\Entity\Review;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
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
    ): Response {
        return $this->render('review/update.html.twig');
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
