<?php

declare(strict_types=1);

namespace App\Tests\Controller\Security;

use App\Tests\Support\ControllerTester;

final class LoginCest
{
    public function loginPageIsRendered(ControllerTester $I): void
    {
        $I->amOnPage('/login');
        $I->seeResponseCodeIs(200);
        $I->see('Please sign in', 'h1');
        $I->seeElement('input[name="_username"]');
        $I->seeElement('input[name="_password"]');
        $I->seeElement('button[type="submit"]');
    }
}
