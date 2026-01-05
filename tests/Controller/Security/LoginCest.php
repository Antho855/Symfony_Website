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

    public function loginWithInvalidCredentialsShowsError(ControllerTester $I): void

    {
        $I->amOnPage('/login');
        $I->fillField('_username', 'faux@email.com');
        $I->fillField('_password', 'mauvais-mdp');
        $I->click('Sign in');
        $I->seeCurrentUrlEquals('/login');
        $I->seeElement('.alert.alert-danger');
        $I->see('Identifiants invalides.', '.alert');
    }
}
