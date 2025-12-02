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
        $I->seeElement('button');
        $I->see('Découvrir les avis', 'button.primary-button');
    }

    public function headerImageIsPresent(ControllerTester $I): void
    {
        $I->amOnPage('/');
        $I->seeResponseCodeIs(200);
        $I->seeElement('img');
        $I->seeElement('img', ['alt' => 'Image de presentation']);
        $I->seeElement('header img.d-none.d-lg-block');
    }
}
