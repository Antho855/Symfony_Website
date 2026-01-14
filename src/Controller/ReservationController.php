<?php

namespace App\Controller;

use App\Entity\Housing;
use App\Entity\Notification;
use App\Entity\Reservation;
use App\Form\ReservationType;
use App\Repository\ReservationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ReservationController extends AbstractController
{
    #[Route('/reservation', name: 'app_reservation')]
    public function index(
        ReservationRepository $reservationRepository,
    ): Response {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        $user = $this->getUser();
        $reservations = $reservationRepository->findReservationsByUser($user);

        return $this->render('reservation/index.html.twig', [
            'reservations' => $reservations,
        ]);
    }

    #[Route('/reservation/create/{id}', requirements: ['id' => '\d+'])]
    public function create(
        Housing $housing,
        EntityManagerInterface $entityManager,
        Request $request,
        ReservationRepository $reservationRepository,
    ): Response {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        $user = $this->getUser();

        if ($user === $housing->getOwner()) {
            return $this->redirectToRoute('app_housing_show', ['id' => $housing->getId()]);
        }

        $user = $this->getUser();
        $reservation = new Reservation();

        $reservation->setHousing($housing);
        $reservation->setUser($this->getUser());

        $form = $this->createForm(ReservationType::class, $reservation);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $startDate = $reservation->getStartDate();
            $endDate = $reservation->getEndDate();
            if ($startDate >= $endDate) {
                $form->get('endDate')->addError(new FormError('La date de fin doit être après la date de début !'));

                return $this->render('reservation/create.html.twig', [
                    'form' => $form,
                    'housing' => $housing,
                    'user' => $user,
                ]);
            }

            if ($reservationRepository->findOverlappingReservationForUser($user, $startDate, $endDate)) {
                $form->get('endDate')->addError(new FormError('Vous avez déjà une réservation compris dans cette dates.'));

                return $this->render('reservation/create.html.twig', [
                    'form' => $form, 'housing' => $housing, 'user' => $user,
                ]);
            }

            $existingNbReservations = $reservationRepository->findOverlappingReservations($housing, $startDate, $endDate);
            if (count($existingNbReservations) >= $housing->getNbBedrooms()) {
                $form->get('endDate')->addError(new FormError('Plus de chambres disponibles sur cette période.'));

                return $this->render('reservation/create.html.twig', [
                    'form' => $form,
                    'housing' => $housing,
                    'user' => $user,
                ]);
            }
            $entityManager->persist($reservation);

            $notifOwner = new Notification();
            $notifOwner->setTitle('Nouvelle réservation de votre logement !');
            $notifOwner->setMessage(
                $user->getFirstName().' vient de réserver votre logement : '.$housing->getTitle()
            );
            $notifOwner->setUser($housing->getOwner());
            $entityManager->persist($notifOwner);

            $notifTenant = new Notification();
            $notifTenant->setTitle('Réservation');
            $notifTenant->setMessage('Votre réservation pour '.$housing->getTitle().' a bien été prise en compte !');
            $notifTenant->setUser($user);
            $entityManager->persist($notifTenant);

            $entityManager->flush();

            return $this->redirectToRoute('app_index');
        }

        return $this->render('reservation/create.html.twig', [
            'form' => $form,
            'housing' => $housing,
            'user' => $this->getUser(),
        ]);
    }

    #[Route('/reservation/{id}/delete', requirements: ['id' => '\d+'])]
    public function delete(
        Request $request,
        Reservation $reservation,
        EntityManagerInterface $entityManager,
    ): Response {
        $user = $this->getUser();

        if ($reservation->getUser() !== $user) {
            $this->redirectToRoute('app_index');
        }

        $form = $this->createFormBuilder($reservation)
            ->add('delete', SubmitType::class, ['label' => 'Supprimer'])
            ->add('cancel', SubmitType::class, ['label' => 'Annuler'])
            ->getForm();

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            if ($form->getClickedButton() === $form->get('delete')) {
                $housing = $reservation->getHousing();

                $notifCancel = new Notification();
                $notifCancel->setTitle('Annulation de réservation');
                $notifCancel->setMessage(
                    $user->getFirstName().' a annulé sa demande pour : '.$housing->getTitle()
                );
                $notifCancel->setUser($housing->getOwner());
                $entityManager->persist($notifCancel);

                $notifTenant = new Notification();
                $notifTenant->setTitle('Réservation');
                $notifTenant->setMessage('Votre réservation pour '.$housing->getTitle().' a bien été supprimer !');
                $notifTenant->setUser($user);
                $entityManager->persist($notifTenant);

                $entityManager->remove($reservation);
                $entityManager->flush();

                return $this->redirectToRoute('app_index', status: 307);
            }

            return $this->redirectToRoute('app_housing_show', ['id' => $reservation->getId()], 307);
        }

        return $this->render('reservation/delete.html.twig', [
            'form' => $form,
            'reservation' => $reservation,
        ]);
    }
}
