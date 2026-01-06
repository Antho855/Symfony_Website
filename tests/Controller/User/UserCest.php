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

    public function updateUser(ControllerTester $I): void
    {
        $userId = $I->haveInRepository(User::class, [
            'email' => 'florian.bardin@gmail.com',
            'password' => password_hash('123456', PASSWORD_BCRYPT),
            'firstName' => 'Florian',
            'lastName' => 'Bardin',
            'bio' => 'Bio',
            'roles' => ['ROLE_USER'],
            'phone' => '0625359548',
            'university' => 'IUT',
            'educationLevel' => 'BUT info 1',
            'isVerified' => true,
        ]);

        $user = $I->grabEntityFromRepository(User::class, ['id' => $userId]);
        $I->amLoggedInAs($user);

        $I->amOnPage('/user/'.$userId.'/update');

        $I->seeResponseCodeIs(200);
        $I->see('Édition de Florian Bardin', 'h1');

        $I->fillField('Prénom', 'Thomas');
        $I->fillField('Biographie', 'Nouvelle Bio');
        $I->fillField('Université', 'IUT Reims');
        $I->fillField('Niveau d\'étude', 'BUT Info 2');

        $I->click('Modifier');
        $I->seeInRepository(User::class, [
            'id' => $userId,
            'firstName' => 'Thomas',
            'lastName' => 'Bardin',
            'bio' => 'Nouvelle Bio',
            'university' => 'IUT Reims',
            'educationLevel' => 'BUT Info 2',
        ]);
    }
}
