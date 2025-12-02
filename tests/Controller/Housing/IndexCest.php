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


}
