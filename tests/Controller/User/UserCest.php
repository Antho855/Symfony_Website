<?php

declare(strict_types=1);

namespace App\Tests\Controller\User;

use App\Entity\User;
use App\Tests\Support\ControllerTester;

final class UserCest
{
    public function createUser(ControllerTester $I): void
    {
        $I->amOnPage('/user/create');

        $I->seeResponseCodeIs(200);
        $I->seeElement('h1');

        $I->fillField('Prénom', 'Anthony');
        $I->fillField('Nom', 'Lor');
        $I->fillField('Email', 'anthony.lor@gmail.com');
        $I->fillField('Mot de Passe', '123456');
        $I->fillField('N° Tel', '0651466178');
        $I->fillField('Université', 'IUT Reims');
        $I->fillField('Niveau d etude', 'BUT Info');
        $I->fillField('Biographie', 'Je suis le goat');

        $I->click('Créer');
        $I->seeInRepository(User::class, [
            'email' => 'anthony.lor@gmail.com',
            'firstName' => 'Anthony',
            'lastName' => 'Lor',
        ]);
    }
}
