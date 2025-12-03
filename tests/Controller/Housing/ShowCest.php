<?php

declare(strict_types=1);

namespace App\Tests\Controller\Housing;

use App\Factory\HousingFactory;
use App\Factory\UserFactory;
use App\Tests\Support\ControllerTester;

final class ShowCest
{
    public function showPageDisplaysMainInfo(ControllerTester $I): void
    {
        $housing = HousingFactory::createOne([
            'title' => 'Villa avec Piscine',
            'description' => 'Une super villa pour étudiants',
            'city' => 'Lyon',
            'type' => 'Maison',
            'nbRooms' => 5,
            'nbBedrooms' => 4,
            'surfaceArea' => 150,
            'owner' => UserFactory::createOne(),
        ]);
        $I->amOnPage('/housing/'.$housing->getId());
        $I->seeResponseCodeIs(200);

        $expectedData = [
            'h2.title' => 'Villa avec Piscine',
            '.text-muted span:first-child' => 'Maison- Lyon',
            '.text-muted span:last-child' => '4 personnes - 5 pièces - 150m²',
            '.col-lg-8 > p:last-of-type' => 'Une super villa pour étudiants',
        ];

        foreach ($expectedData as $selector => $expectedText) {
            $I->assertEquals($expectedText, trim($I->grabTextFrom($selector)));
        }
    }

    public function showPageDisplaysOwnerInfo(ControllerTester $I): void
    {
        $owner = UserFactory::createOne([
            'firstName' => 'Jean',
            'lastName' => 'Dupont',
            'university' => 'IUT Lens',
        ]);
        $housing = HousingFactory::createOne([
            'owner' => $owner,
        ]);

        $I->amOnPage('/housing/'.$housing->getId());

        $expectedData = [
            '.card-text span.fw-bold' => 'Jean DUPONT',
        ];

        foreach ($expectedData as $selector => $expectedText) {
            $I->assertEquals($expectedText, trim($I->grabTextFrom($selector)));
        }

        $I->assertStringContainsString('Université : IUT Lens', $I->grabTextFrom('.card-text'));
    }

    public function showPageDisplaysPriceCorrectly(ControllerTester $I): void
    {
        $user = UserFactory::createOne();
        $I->amLoggedInAs($user);

        $housing = HousingFactory::createOne([
            'price' => 1500,
            'owner' => UserFactory::createOne(),
        ]);

        $I->amOnPage('/housing/'.$housing->getId());

        $expectedData = [
            '.card h4' => '1 500 € / mois',
            '.fixed-bottom h5' => '1 500 € / mois',
            '.primary-button' => 'Réserver', // Maintenant, le test trouvera bien ce texte !
        ];

        foreach ($expectedData as $selector => $expectedText) {
            $I->assertEquals($expectedText, trim($I->grabTextFrom($selector)));
        }
    }

    public function carouselIsPresent(ControllerTester $I): void
    {
        $housing = HousingFactory::createOne([
            'owner' => UserFactory::createOne(),
        ]);
        $I->amOnPage('/housing/'.$housing->getId());

        $I->seeElement('#housingCarousel_'.$housing->getId());
    }
}
