<?php

namespace App\Controller;

use App\Entity\Housing;
use App\Repository\HousingRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\Routing\Attribute\Route;

final class HousingController extends AbstractController
{
    #[Route('/housing', name: 'app_housing')]
    public function index(HousingRepository $housingRepository,
                          #[MapQueryParameter] ?string $search,
                          #[MapQueryParameter] ?string $sort,
                          #[MapQueryParameter] ?string $order): Response
    {
        $housings = $housingRepository->search($search, $sort, $order ?? 'ASC');

        return $this->render('housing/index.html.twig', [
            'housings' => $housings,
            'search' => $search,
            'sort' => $sort ?? '',
            'order' => $order ?? 'ASC',
        ]);
    }

    #[Route('/housing/{id}', name: 'app_housing_show', requirements: ['id' => '\d+'])]
    public function show(Housing $housing): Response
    {
        return $this->render('housing/show.html.twig', ['housing' => $housing]);
    }
}
