<?php

namespace App\Controller;

use App\Repository\HousingRepository;
use App\Repository\ReviewRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class IndexController extends AbstractController
{
    #[Route('/', name: 'app_index')]
    public function index(HousingRepository $housingRepository, ReviewRepository $reviewRepository): Response
    {
        $recommandationsLists = $housingRepository->findRecommendation(['Paris', 'Reims', 'Lyon']);

        $reviews = $reviewRepository->findRandomReviews();

        return $this->render('index/index.html.twig', [
            'recommendations_lists' => $recommandationsLists,
            'reviews' => $reviews,
        ]);
    }
}
