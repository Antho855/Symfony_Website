<?php

declare(strict_types=1);

namespace App\Tests\Controller\Housing;

use App\Entity\Housing;
use App\Entity\User;
use App\Tests\Support\ControllerTester;

final class HousingShowCest
{
    public function showPageDisplaysMainInfo(ControllerTester $I): void
    {
        $ownerId = $I->haveInRepository(User::class, [
            'email' => 'matheo.seurat@gmail.com',
            'password' => password_hash('123456', PASSWORD_BCRYPT),
            'firstName' => 'Mathéo',
            'lastName' => 'Seurat',
            'university' => 'IUT Reims',
            'educationLevel' => 'BUT Info 2',
            'phone' => '0615236710',
            'bio' => 'Bio',
            'photo' => null,
        ]);
        $owner = $I->grabEntityFromRepository(User::class, ['id' => $ownerId]);

        $housingId = $I->haveInRepository(Housing::class, [
            'creationDate' => new \DateTime('2001-02-05'),
            'title' => 'Villa avec Piscine',
            'description' => 'Villa avec piscine',
            'city' => 'Lyon',
            'type' => 'Maison',
            'status' => 'Disponible',
            'nbRooms' => 5,
            'nbBedrooms' => 4,
            'surfaceArea' => 150,
            'price' => 1500,
            'owner' => $owner,
            'address' => '10 rue de la Lionne',
            'postalCode' => '69000',
        ]);

        $I->amOnPage('/housing/'.$housingId);
        $I->seeResponseCodeIs(200);

        $I->see('Villa avec Piscine', 'h2.title');
        $I->see('Villa avec piscine');
        $I->see('Maison • Lyon', '.text-muted span');
        $I->see('4 Chambre(s) disponible(s) • 5 pièce(s) • 150m²', '.text-muted span');
    }

    public function showPageDisplaysOwnerInfo(ControllerTester $I): void
    {
        $ownerId = $I->haveInRepository(User::class, [
            'email' => 'matheo.seurat@gmail.com',
            'password' => password_hash('123456', PASSWORD_BCRYPT),
            'firstName' => 'Mathéo',
            'lastName' => 'Seurat',
            'university' => 'IUT Reims',
            'educationLevel' => 'BUT Info 2',
            'phone' => '0615236710',
            'bio' => 'Bio',
            'photo' => null,
        ]);
        $owner = $I->grabEntityFromRepository(User::class, ['id' => $ownerId]);

        $housingId = $I->haveInRepository(Housing::class, [
            'creationDate' => new \DateTime('now'),
            'title' => 'Logement étudiant',
            'owner' => $owner,
            'price' => 500,
            'city' => 'Paris',
            'description' => 'desc',
            'nbRooms' => 1,
            'nbBedrooms' => 1,
            'surfaceArea' => 20,
            'type' => 'Appartement',
            'status' => 'Disponible',
            'address' => 'Rue de la Cour',
            'postalCode' => '75000',
        ]);

        $I->amOnPage('/housing/'.$housingId);
        $I->see('Mathéo SEURAT', '.card-text span.fw-bold');
        $I->see('Université : IUT Reims');
    }

    public function showPageDisplaysPriceCorrectly(ControllerTester $I): void
    {
        $ownerId = $I->haveInRepository(User::class, [
            'email' => 'matheo.seurat@gmail.com',
            'password' => password_hash('123456', PASSWORD_BCRYPT),
            'firstName' => 'Mathéo',
            'lastName' => 'Seurat',
            'university' => 'IUT Reims',
            'educationLevel' => 'BUT Info 2',
            'phone' => '0615236710',
            'bio' => 'Bio',
            'photo' => null,
        ]);
        $owner = $I->grabEntityFromRepository(User::class, ['id' => $ownerId]);

        $housingId = $I->haveInRepository(Housing::class, [
            'creationDate' => new \DateTime('1996-05-03'),
            'title' => 'Logement Luxe',
            'price' => 2500,
            'owner' => $owner,
            'city' => 'Paris',
            'description' => 'description',
            'nbRooms' => 1,
            'nbBedrooms' => 1,
            'surfaceArea' => 20,
            'type' => 'Appartement',
            'status' => 'Disponible',
            'address' => 'Rue de la Paix',
            'postalCode' => '75000',
        ]);

        $I->amOnPage('/housing/'.$housingId);
        $I->see('2 500 €', '.card h4');
        $I->see('/ Mois', '.card p');
        $I->see('2 500 € / mois', '.fixed-bottom h5');
        $I->see('Réserver', '.primary-button');
    }

    public function carouselIsPresent(ControllerTester $I): void
    {
        $ownerId = $I->haveInRepository(User::class, [
            'email' => 'matheo.seurat@gmail.com',
            'password' => password_hash('123456', PASSWORD_BCRYPT),
            'firstName' => 'Mathéo',
            'lastName' => 'Seurat',
            'university' => 'IUT Reims',
            'educationLevel' => 'BUT Info 2',
            'phone' => '0615236710',
            'bio' => 'Bio',
            'photo' => null,
        ]);
        $owner = $I->grabEntityFromRepository(User::class, ['id' => $ownerId]);

        $housingId = $I->haveInRepository(Housing::class, [
            'creationDate' => new \DateTime('now'),
            'title' => 'Logement Carousel',
            'owner' => $owner,
            'price' => 500,
            'city' => 'Paris',
            'description' => 'description',
            'nbRooms' => 1,
            'nbBedrooms' => 1,
            'surfaceArea' => 20,
            'type' => 'Appartement',
            'status' => 'Disponible',
            'address' => 'Rue de Triomphe',
            'postalCode' => '75000',
        ]);

        $I->amOnPage('/housing/'.$housingId);
        $I->seeElement('#housingCarousel_'.$housingId);
        $I->seeElement('.carousel-item');
    }
}
