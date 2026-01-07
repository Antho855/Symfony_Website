<?php

declare(strict_types=1);

namespace App\Tests\Controller\Housing;

use App\Entity\Housing;
use App\Entity\User;
use App\Factory\HousingFactory;
use App\Factory\UserFactory;
use App\Tests\Support\ControllerTester;

final class HousingIndexCest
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
        $ownerId = $I->haveInRepository(User::class, [
            'email' => 'constantin.lyfoung@gmail.com',
            'password' => password_hash('123456', PASSWORD_BCRYPT),
            'firstName' => 'Constantin',
            'lastName' => 'Lyfoung',
            'university' => 'IUT Reims',
            'educationLevel' => 'BUT Info 2',
            'phone' => '0653984216',
            'bio' => 'Bio',
            'photo' => null,
            'isVerified' => true,
        ]);

        $owner = $I->grabEntityFromRepository(User::class, ['id' => $ownerId]);

        for ($i = 1; $i <= 3; ++$i) {
            $I->haveInRepository(Housing::class, [
                'creationDate' => new \DateTime('2005-04-03'),
                'title' => 'Maison '.$i,
                'owner' => $owner,
                'price' => 500 + (50 * $i),
                'city' => 'Reims',
                'description' => 'Description',
                'nbRooms' => 4,
                'nbBedrooms' => 3,
                'surfaceArea' => 100,
                'type' => 'Maison',
                'status' => 'Disponible',
                'address' => '165 rue de Cernay',
                'postalCode' => '51100',
            ]);
        }

        $I->amOnPage('/housing');
        $I->seeResponseCodeIs(200);
        $I->seeNumberOfElements('.carousel', 3);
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
