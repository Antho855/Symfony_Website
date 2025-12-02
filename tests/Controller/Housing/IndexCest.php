<?php

declare(strict_types=1);


namespace App\Tests\Controller\Housing;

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


}
