<?php

namespace App\Controller;

use App\Entity\Housing;
use App\Entity\Review;
use App\Form\ReviewType;
use App\Repository\ReservationRepository;
use App\Repository\ReviewRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ReviewController extends AbstractController
{
    #[Route('/review', name: 'app_review')]
    public function index(
        ReviewRepository $reviewRepository,
    ): Response {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        $user = $this->getUser();
        $reviews = $reviewRepository->findReviewsByUser($user);

        return $this->render('review/index.html.twig', [
            'reviews' => $reviews,
        ]);
    }

    #[Route('/review/{id}/update', requirements: ['id' => '\d+'])]
    public function update(
        Review $review,
        Request $request,
        EntityManagerInterface $entityManager,
    ): Response {
        $user = $this->getUser();

        if ($review->getReservation()->getUser() !== $user) {
            throw $this->createAccessDeniedException('Vous ne pouvez pas modifier cet avis.');
        }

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

    #[Route('/review/create/{id}', requirements: ['id' => '\d+'])]
    public function create(
        Request $request,
        Housing $housing,
        EntityManagerInterface $entityManager,
        ReservationRepository $reservationRepository,
        ReviewRepository $reviewRepository,
    ): Response {
        $user = $this->getUser();

        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        $existingReservation = $reservationRepository->findOneBy([
            'user' => $user,
            'housing' => $housing,
        ]);

        if (!$existingReservation) {
            return $this->redirectToRoute('app_housing_show', ['id' => $housing->getId()]);
        }

        if ($reviewRepository->hasUserReviewedHousing($user, $housing)) {
            return $this->redirectToRoute('app_housing_show', ['id' => $housing->getId()]);
        }

        $review = new Review();

        $review->setReviewDate(new \DateTime());

        $form = $this->createForm(ReviewType::class, $review, [
            'user' => $user,
            'housing' => $housing,
        ]);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($review);
            $entityManager->flush();

            return $this->redirectToRoute('app_housing_show', ['id' => $housing->getId()]);
        }

        return $this->render('review/create.html.twig', [
            'form' => $form,
            'housing' => $housing,
        ]);
    }

    #[Route('/review/{id}/delete', requirements: ['id' => '\d+'])]
    public function delete(
        Request $request,
        Review $review,
        EntityManagerInterface $entityManager,
    ): Response {
        if ($review->getReservation()->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException('Vous ne pouvez pas supprimer cet avis.');
        }

        $form = $this->createFormBuilder($review)
            ->add('delete', SubmitType::class, ['label' => 'Supprimer'])
            ->add('cancel', SubmitType::class, ['label' => 'Annuler'])
            ->getForm();

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $housingId = $review->getReservation()->getHousing()->getId();

            if ($form->get('delete')->isClicked()) {
                $entityManager->remove($review);
                $entityManager->flush();
                $this->addFlash('success', 'Avis supprimé.');
            }

            return $this->redirectToRoute('app_housing_show', ['id' => $housingId]);
        }

        return $this->render('review/delete.html.twig', [
            'review' => $review,
            'form' => $form,
        ]);
    }
}
