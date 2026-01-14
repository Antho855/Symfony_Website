<?php

namespace App\DataFixtures;

use App\Factory\HousingFactory;
use App\Factory\UserFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class HousingFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $profils = json_decode(file_get_contents('housingData.json', true), true);
        shuffle($profils);
        $selection = array_slice($profils, 0, 70);

        HousingFactory::createSequence(
            array_map(static function ($profil) {
                return [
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
            }, $selection)
        );
    }

    public function getDependencies(): array
    {
        return [
            UserFixtures::class,
        ];
    }
}
