<?php

namespace App\DataFixtures;

use App\Factory\HousingFactory;
use App\Factory\ReservationFactory;
use App\Factory\UserFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class ReservationFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        ReservationFactory::createMany(50,
            static function () {
                return [
                    'user' => UserFactory::random(),
                    'housing' => HousingFactory::random(),
                ];
            });
    }

    public function getDependencies(): array
    {
        return [
            HousingFixtures::class,
            UserFixtures::class,
        ];
    }
}
