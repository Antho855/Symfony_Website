<?php

declare(strict_types=1);

namespace App\Tests\Controller\User;

use App\Entity\User;
use App\Tests\Support\ControllerTester;

final class IndexCest
{
    public function userProfileIsRenderedCorrectly(ControllerTester $I): void
    {
        $email = 'profil@test.com';
        $firstName = 'Alice';
        $lastName = 'Wonderland';
        $university = 'Université de Paris';
        $bio = 'bio test.';

        $userId = $I->haveInRepository(User::class, [
            'email' => $email,
            'password' => password_hash('password123', PASSWORD_BCRYPT),
            'roles' => ['ROLE_USER'],
            'firstName' => $firstName,
            'lastName' => $lastName,
            'phone' => '0699887766',
            'university' => $university,
            'educationLevel' => 'Master 1',
            'bio' => $bio,
            'photo' => null,
            'isVerified' => true,
        ]);

        $user = $I->grabEntityFromRepository(User::class, ['id' => $userId]);

        $I->amLoggedInAs($user);
        $I->amOnPage('/user/'.$userId);
        $I->seeResponseCodeIs(200);

        $I->see("$firstName $lastName", 'h3');
        $I->see("$university (Master 1)");
        $I->see('0699887766');
        $I->see($email);
        $I->see($bio, '.border.rounded-5');
        $I->seeElement('img', ['alt' => 'Avatar par défaut']);
        $I->see('Modifier votre profil', 'a');
    }
}
