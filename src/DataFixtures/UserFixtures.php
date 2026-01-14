<?php

namespace App\DataFixtures;

use App\Factory\UserFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

use function Zenstruck\Foundry\faker;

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
        UserFactory::createMany(
            120,
            static function () {
                $profils = json_decode(file_get_contents('userData.json', true), true);
                $profil = faker()->randomElement($profils);

                return
                    [
                        'bio' => $profil['bio'],
                        'educationLevel' => $profil['educationLevel'],
                        'university' => $profil['university'],
                        'roles' => ['ROLE_USER'],
                    ];
            }
        );

        $manager->flush();
    }
}
