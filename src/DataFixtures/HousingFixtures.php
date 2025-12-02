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
        HousingFactory::createMany(
            5,
            static function () {
                return [
                    'owner' => UserFactory::random(),
                    'status' => 'Disponible',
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
