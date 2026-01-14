<?php

namespace App\DataFixtures;

use App\Factory\UserFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

set_include_path(__DIR__.'/data');
class UserFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        UserFactory::createOne([
            'firstname' => 'Tony',
            'lastname' => 'Stark',
            'email' => 'root@example.com',
            'roles' => ['ROLE_ADMIN'],
            'password' => 'test',
            'bio' => 'Je suis un admin',
            'phone' => '0123456789',
            'university' => 'IUT Reims',
            'educationLevel' => '1ère année',
        ]);
        $profils = json_decode(file_get_contents('userData.json', true), true);
        shuffle($profils);
        $selection = array_slice($profils, 0, 150);
        UserFactory::createSequence($selection);
    }
}
