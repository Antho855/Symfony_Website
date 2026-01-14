<?php

namespace App\DataFixtures;

use App\Factory\ReservationFactory;
use App\Factory\ReviewFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class ReviewFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        ReviewFactory::createMany(30,
            static function () {
                return [
                    'reservation' => ReservationFactory::random(),
                ];
            });
    }

    public function getDependencies(): array
    {
        return [
            ReservationFixtures::class,
        ];
    }
}
