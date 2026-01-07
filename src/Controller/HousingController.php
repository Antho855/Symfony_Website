<?php

namespace App\Controller;

use App\Entity\Housing;
use App\Entity\HousingPhoto;
use App\Form\HousingType;
use App\Repository\HousingRepository;
use App\Repository\ReservationRepository;
use App\Repository\ReviewRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\String\Slugger\SluggerInterface;

final class HousingController extends AbstractController
{
    #[Route('/housing', name: 'app_housing')]
    public function index(
        HousingRepository $housingRepository,
        #[MapQueryParameter] ?string $search,
        #[MapQueryParameter] ?string $sort,
        #[MapQueryParameter] ?string $order
    ): Response {
        $housings = $housingRepository->search($search, $sort, $order ?? 'ASC');

        return $this->render('housing/index.html.twig', [
            'housings' => $housings,
            'search' => $search,
            'sort' => $sort ?? '',
            'order' => $order ?? 'ASC',
        ]);
    }

    #[Route('/housing/{id}', name: 'app_housing_show', requirements: ['id' => '\d+'])]
    public function show(
        Housing $housing,
        ReviewRepository $reviewRepository,
        ReservationRepository $reservationRepository
    ): Response {
        $canReview = false;
        $user = $this->getUser();

        if ($user) {
            $reservation = $reservationRepository->findOneBy([
                'user' => $user,
                'housing' => $housing
            ]);

            $alreadyReviewed = $reviewRepository->hasUserReviewedHousing($user, $housing);

            if ($reservation
                && $reservation->getEndDate() < new \DateTime()
                && !$alreadyReviewed) {
                $canReview = true;
            }
        }

        $reviews = $reviewRepository->findReviewsByHousing($housing);

        return $this->render('housing/show.html.twig', [
            'housing' => $housing,
            'reviews' => $reviews,
            'canReview' => $canReview,
        ]);
    }

    #[Route('/housing/create', name: 'app_housing_create', requirements: ['id' => '\d+'])]
    public function create(Request $request, EntityManagerInterface $entityManager, HousingRepository $housingRepository, SluggerInterface $slugger): Response
    {
        $user = $this->getUser();
        if (!$user) {
            return $this->redirectToRoute('app_login');
        }
        $existingHousing = $housingRepository->findOneBy(['owner' => $user]);
        if ($existingHousing) {
            return $this->redirectToRoute('app_housing_update', ['id' => $existingHousing->getId()]);
        }

        $housing = new Housing();
        $form = $this->createForm(HousingType::class, $housing);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $housing->setOwner($this->getUser());

            $images = $form->get('images')->getData();
            foreach ($images as $image) {
                $originalFilename = pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFilename = $slugger->slug($originalFilename);
                $newFilename = $safeFilename.'-'.uniqid().'.'.$image->guessExtension();

                try {
                    $image->move(
                        $this->getParameter('photo_dir'),
                        $newFilename
                    );
                } catch (FileException $e) {
                }

                $photo = new HousingPhoto();
                $photo->setPhotoFilename($newFilename);
                $housing->addPhoto($photo);
            }

            $entityManager->persist($housing);
            $entityManager->flush();

            return $this->redirectToRoute('app_housing_show', ['id' => $housing->getId()]);
        }

        return $this->render('housing/create.html.twig', ['form' => $form]);
    }

    #[Route('/housing/{id}/update', name: 'app_housing_update', requirements: ['id' => '\d+'])]
    public function update(Housing $housing, Request $request, EntityManagerInterface $entityManager, SluggerInterface $slugger): Response
    {
        if ($housing->getOwner() !== $this->getUser()) {
            return $this->redirectToRoute('app_housing');
        }
        $form = $this->createForm(HousingType::class, $housing);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $images = $form->get('images')->getData();
            foreach ($images as $image) {
                $originalFilename = pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFilename = $slugger->slug($originalFilename);
                $newFilename = $safeFilename.'-'.uniqid().'.'.$image->guessExtension();

                try {
                    $image->move(
                        $this->getParameter('photo_dir'),
                        $newFilename
                    );
                } catch (FileException $e) {
                }

                $photo = new HousingPhoto();
                $photo->setPhotoFilename($newFilename);
                $housing->addPhoto($photo);
            }

            $entityManager->flush();

            return $this->redirectToRoute('app_housing_show', ['id' => $housing->getId()]);
        }

        return $this->render(
            'housing/update.html.twig',
            ['form' => $form,
                'housing' => $housing, ]
        );
    }

    #[Route('/housing/{id}/delete', requirements: ['id' => '\d+'])]
    public function delete(Housing $housing, Request $request, EntityManagerInterface $entityManager): Response
    {
        if ($housing->getOwner() !== $this->getUser()) {
            return $this->redirectToRoute('app_housing');
        }

        $form = $this->createFormBuilder()
            ->add('delete', SubmitType::class)
            ->add('cancel', SubmitType::class)
            ->getForm();

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            if ($form->get('delete')->isClicked()) {
                $photoDir = $this->getParameter('photo_dir');
                foreach ($housing->getPhotos() as $photo) {
                    $filePath = $photoDir.'/'.$photo->getPhotoFilename();
                    if (file_exists($filePath)) {
                        unlink($filePath);
                    }
                }

                $entityManager->remove($housing);
                $entityManager->flush();

                return $this->redirectToRoute('app_housing');
            }

            return $this->redirectToRoute('app_housing');
        }

        return $this->render(
            'housing/delete.html.twig',
            ['housing' => $housing,
                'form' => $form->createView(),
            ]
        );
    }
}
