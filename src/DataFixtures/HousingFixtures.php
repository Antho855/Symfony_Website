<?php

namespace App\DataFixtures;

use App\Factory\HousingFactory;
use App\Factory\UserFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

use function Zenstruck\Foundry\faker;

class HousingFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        HousingFactory::createMany(
            80,
            static function () {
                $profils = json_decode(file_get_contents('housingData.json', true), true);
                $profil = faker()->randomElement($profils);

                return
                    [
                        'owner' => UserFactory::random(),
                        'title' => $profil['title'],
                        'city' => $profil['city'],
                        'description' => $profil['description'],
                        'nbRooms' => $profil['nbRooms'],
                        'nbBedrooms' => $profil['nbBedrooms'],
                        'postalCode' => $profil['postalCode'],
                        'price' => $profil['price'],
                        'surfaceArea' => $profil['surfaceArea'],
                        'type' => $profil['type'],
                    ];
            }
        );
    }

    public function getDependencies(): array
    {
        return [
            UserFixtures::class,
        ];
    }
}
