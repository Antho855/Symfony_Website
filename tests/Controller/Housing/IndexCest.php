<?php

declare(strict_types=1);

namespace App\Tests\Controller\Housing;

use App\Factory\HousingFactory;
use App\Factory\UserFactory;
use App\Tests\Support\ControllerTester;

final class IndexCest
{
    public function housingListIsEmpty(ControllerTester $I): void
    {
        $I->amOnPage('/housing');
        $I->seeResponseCodeIs(200);
        $I->see('Tous les espaces de co-living', 'h3');
        $I->see('Pas de logements');
    }

    public function housingListContainsRightNumberOfItems(ControllerTester $I): void
    {
        HousingFactory::createMany(3, [
            'owner' => UserFactory::createOne(),
        ]);

        $I->amOnPage('/housing');
        $I->seeResponseCodeIs(200);
        $I->seeNumberOfElements('.row a[href*="/housing/"]', 3);
    }

    public function housingCardDisplaysCorrectInfo(ControllerTester $I): void
    {
        HousingFactory::createOne([
            'city' => 'Paris',
            'nbBedrooms' => 4,
            'price' => 850,
            'type' => 'Appartement',
            'owner' => UserFactory::createOne(),
        ]);

        $I->amOnPage('/housing');

        $expectedData = [
            'Appartement',
            '4 Personnes',
            'Paris',
            '850€ / mois',
        ];

        foreach ($expectedData as $text) {
            $I->see($text, '.row');
        }
    }

    public function clickOnHousingCardRedirectsToShowPage(ControllerTester $I): void
    {
        $housing = HousingFactory::createOne([
            'title' => 'Mon Super Coliving',
            'owner' => UserFactory::createOne(),
        ]);

        $I->amOnPage('/housing');
        $I->click('.row a');
        $I->seeResponseCodeIs(200);
        $I->seeCurrentRouteIs('app_housing_show', ['id' => $housing->getId()]);
    }
}
