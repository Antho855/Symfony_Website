<?php

namespace App\Controller;

use App\Entity\Housing;
use App\Form\HousingType;
use App\Repository\HousingRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\HttpFoundation\Request;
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

    #[Route('/housing/create', name: 'app_housing_create', requirements: ['id' => '\d+'])]
    public function create(Request $request, EntityManagerInterface $entityManager, HousingRepository $housingRepository): Response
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

            $entityManager->persist($housing);
            $entityManager->flush();

            return $this->redirectToRoute('app_housing_show', ['id' => $housing->getId()]);
        }

        return $this->render('housing/create.html.twig', ['form' => $form]);
    }

    #[Route('//housing/{id}/update', name: 'app_housing_update', requirements: ['id' => '\d+'])]
    public function update(Housing $housing, Request $request, EntityManagerInterface $entityManager): Response
    {
        if ($housing->getOwner() !== $this->getUser()) {
            return $this->redirectToRoute('app_housing');
        }
        $form = $this->createForm(HousingType::class, $housing);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_housing_show', ['id' => $housing->getId()]);
        }

        return $this->render('housing/update.html.twig',
            ['form' => $form,
                'housing' => $housing, ]);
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
                $entityManager->remove($housing);
                $entityManager->flush();

                return $this->redirectToRoute('app_housing');
            }

            return $this->redirectToRoute('app_housing');
        }

        return $this->render('housing/delete.html.twig',
            ['housing' => $housing,
                'form' => $form->createView(),
            ]);
    }
}
