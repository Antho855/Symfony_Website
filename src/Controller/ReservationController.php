<?php

namespace App\Controller;

use App\Entity\Housing;
use App\Entity\Reservation;
use App\Form\ReservationType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ReservationController extends AbstractController
{
    #[Route('/reservation', name: 'app_reservation')]
    public function index(): Response
    {
        return $this->render('reservation/index.html.twig', [
            'controller_name' => 'ReservationController',
        ]);
    }

    #[Route('/reservation/create/{id}', requirements: ['id' => '\d+'])]
    public function create(
        Housing $housing,
        EntityManagerInterface $entityManager,
        Request $request,
    ): Response {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        $reservation = new Reservation();

        $reservation->setHousing($housing);
        $reservation->setUser($this->getUser());

        $form = $this->createForm(ReservationType::class, $reservation);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($reservation);
            $entityManager->flush();
            return $this->redirectToRoute('app_index');
        }

        return $this->render('reservation/create.html.twig', [
            'form' => $form,
            'housing' => $housing,
        ]);
    }

    #[Route('/reservation/delete/{id}', requirements: ['id' => '\d+'])]
    public function delete(Reservation $reservation): Response
    {
        return $this->render('reservation/index.html.twig', [
            'controller_name' => 'ReservationController',
        ]);
    }
}
