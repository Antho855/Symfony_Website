<?php

declare(strict_types=1);

namespace App\Tests\Controller\Index;

use App\Factory\HousingFactory;
use App\Factory\ReservationFactory;
use App\Factory\ReviewFactory;
use App\Factory\UserFactory;
use App\Tests\Support\ControllerTester;

final class IndexCest
{
    public function homePageShowsMainTitleAndDescription(ControllerTester $I): void
    {
        $I->amOnPage('/');
        $I->seeResponseCodeIs(200);
        $I->seeElement('h1');
        $I->see('CoLive - Partage ton espace, allège tes loyers, enrichis ton expérience.', 'h1');
        $I->see('CoLive est la plateforme pensée pour les étudiants en alternance', 'p');
    }

    public function callToActionButtonIsVisible(ControllerTester $I): void
    {
        $I->amOnPage('/');
        $I->seeResponseCodeIs(200);
        $I->seeElement('button.primary-button');
        $I->see('Découvrir les offres', 'button.primary-button');
    }

    public function headerImageIsPresent(ControllerTester $I): void
    {
        $I->amOnPage('/');
        $I->seeResponseCodeIs(200);
        $I->seeElement('header img.d-none.d-lg-block');
        $I->seeElement('header img', ['alt' => 'Image de presentation']);
    }

    public function housingRecommendationsAreVisible(ControllerTester $I): void
    {
        HousingFactory::createMany(3, [
            'city' => 'Paris',
            'title' => 'Logement Parisien',
            'price' => 800,
            'status' => 'Disponible',
            'nbRooms' => 3,
        ]);

        HousingFactory::createMany(2, [
            'city' => 'Lyon',
            'price' => 600,
        ]);

        $I->amOnPage('/');
        $I->seeResponseCodeIs(200);
        $I->see('Espace de co-living • Paris', 'h3');
        $I->see('Espace de co-living • Lyon', 'h3');
        $I->see('Logement Parisien');
        $I->see('800 € / Mois');
        $I->see('600 € / Mois');
        $I->see('3 pièces');
        $I->seeNumberOfElements('a[href*="/housing/"]', 5);
    }

    public function reviewsSectionIsVisible(ControllerTester $I): void
    {
        ReviewFactory::createMany(2, [
            'rating' => 5,
            'comment' => 'Très belle villa',
            'reservation' => ReservationFactory::new([
                'user' => UserFactory::new([
                    'firstName' => 'Anthony',
                    'lastName' => 'Lor',
                ]),
                'housing' => HousingFactory::new(['title' => 'Villa']),
            ]),
        ]);

        $I->amOnPage('/');

        $I->see("Ils ont fait l'expérience", 'h3');
        $I->see('Lor Anthony');
        $I->see('Très belle villa');
        $I->see('Villa');
    }

    public function clickOnHousingCardRedirectsToShowPage(ControllerTester $I): void
    {
        $housing = HousingFactory::createOne([
            'title' => 'Logement Unique',
            'city' => 'Paris',
            'status' => 'Disponible',
        ]);

        $I->amOnPage('/');
        $I->click('Logement Unique');

        $I->seeResponseCodeIs(200);
        $I->seeCurrentRouteIs('app_housing_show', ['id' => $housing->getId()]);
    }

    public function clickOnLoginButtonRedirectsToLoginPage(ControllerTester $I): void
    {
        $I->amOnPage('/');
        $I->click('Se connecter');
        $I->seeResponseCodeIs(200);
        $I->seeCurrentUrlEquals('/login');
    }

    public function searchBarRedirectsToResults(ControllerTester $I): void
    {
        $I->amOnPage('/');
        $I->fillField('input[name="search"]', 'Reims');
        $I->click('button[type="submit"]');
        $I->seeResponseCodeIs(200);
        $I->seeCurrentUrlMatches('~search=Reims~');
        $I->seeCurrentUrlMatches('~order=ASC~');
    }
}
