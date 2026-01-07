<?php

declare(strict_types=1);

namespace App\Tests\Controller\Security;

use App\Entity\User;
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

    public function loginWithValidCredentialsRedirectsToHome(ControllerTester $I): void
    {
        $email = 'testlogin@colive.fr';
        $plainPassword = 'password123';
        $firstName = 'Jean';
        $lastName = 'Dupont';

        $I->haveInRepository(User::class, [
            'email' => $email,
            'password' => password_hash($plainPassword, PASSWORD_BCRYPT),
            'roles' => ['ROLE_USER'],
            'firstName' => $firstName,
            'lastName' => $lastName,
            'bio' => 'Bio',
            'phone' => '0612345678',
            'university' => 'Université de Reims',
            'educationLevel' => 'Licence 3',
            'isVerified' => true,
        ]);

        $I->amOnPage('/login');
        $I->fillField('_username', $email);
        $I->fillField('_password', $plainPassword);

        $I->click('Sign in');
        $I->seeResponseCodeIs(200);
        $I->seeCurrentUrlEquals('/');
        $I->dontSee('Se connecter');
        $I->see("Se déconnecter de $firstName $lastName");
    }

    public function clickOnRegisterLinkGoesToRegistration(ControllerTester $I): void
    {
        $I->amOnPage('/login');
        $I->click('Pas de compte ? Créer un compte.');
        $I->seeResponseCodeIs(200);
        $I->seeCurrentUrlMatches('~^/user/create~');
    }
}
