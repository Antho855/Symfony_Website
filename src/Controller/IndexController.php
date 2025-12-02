<?php

namespace App\Controller;

use App\Repository\HousingRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class IndexController extends AbstractController
{
    #[Route('/', name: 'app_index')]
    public function index(HousingRepository $housingRepository): Response
    {
        $recommandationLists = $housingRepository->findRecommendation(['Paris', 'Reims', 'Lyon']);

        return $this->render('index/index.html.twig', [
            'recommendation_lists' => $recommandationLists,
        ]);
    }
}
