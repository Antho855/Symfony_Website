<?php

declare(strict_types=1);

namespace App\Tests\Controller\Index;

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
        $I->amOnPage('/');
        $I->seeResponseCodeIs(200);
        $I->see('Espace de co-living', 'h3');
        $I->seeElement('a.container.flex-shrink-0');
        $I->see('€ / Mois', '.text-muted');
    }

    public function reviewsSectionIsVisible(ControllerTester $I): void
    {
        $I->amOnPage('/');
        $I->seeResponseCodeIs(200);
        $I->see("Ils ont fait l'expérience", 'h3');
        $I->seeElement('div.border.rounded-4');
    }

    public function clickOnHousingCardRedirectsToShowPage(ControllerTester $I): void
    {
        $I->amOnPage('/');
        $I->click('a.container.flex-shrink-0');
        $I->seeResponseCodeIs(200);
        $I->seeCurrentUrlMatches('~^/housing/\d+~');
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
