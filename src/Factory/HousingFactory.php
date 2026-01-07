<?php

namespace App\Factory;

use App\Entity\Housing;
use Zenstruck\Foundry\Persistence\PersistentProxyObjectFactory;

/**
 * @extends PersistentProxyObjectFactory<Housing>
 */
final class HousingFactory extends PersistentProxyObjectFactory
{
    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#factories-as-services
     *
     * @todo inject services if required
     */
    public function __construct()
    {
    }

    #[\Override]
    public static function class(): string
    {
        return Housing::class;
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#model-factories
     *
     * @todo add your default values here
     */
    #[\Override]
    protected function defaults(): array|callable
    {
        $nbRoom = self::faker()->randomNumber(1);
        $nbBedroom = self::faker()->numberBetween(1, $nbRoom);

        return [
            'address' => self::faker()->streetAddress(),
            'city' => self::faker()->city(),
            'creationDate' => \DateTime::createFromFormat('Y-m-d', self::faker()->date()),
            'description' => self::faker()->text(250),
            'nbBedrooms' => $nbBedroom,
            'nbRooms' => $nbRoom,
            'postalCode' => self::faker()->postcode(),
            'price' => self::faker()->randomFloat(2, 200, 1000),
            'status' => self::faker()->Word(),
            'surfaceArea' => self::faker()->randomFloat(2, 1),
            'title' => self::faker()->word(),
            'type' => self::faker()->word(),
            'owner' => UserFactory::new(),
        ];
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#initialization
     */
    #[\Override]
    protected function initialize(): static
    {
        return $this
            // ->afterInstantiate(function(Housing $housing): void {})
        ;
    }
}
