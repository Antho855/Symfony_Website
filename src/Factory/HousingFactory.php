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
        return [
            'address' => self::faker()->text(255),
            'city' => self::faker()->text(255),
            'creationDate' => self::faker()->dateTime(),
            'description' => self::faker()->text(255),
            'nbBedrooms' => self::faker()->randomNumber(),
            'nbRooms' => self::faker()->randomNumber(),
            'owner' => UserFactory::new(),
            'postalCode' => self::faker()->text(255),
            'price' => self::faker()->randomFloat(),
            'status' => self::faker()->text(255),
            'surfaceArea' => self::faker()->randomFloat(),
            'title' => self::faker()->text(255),
            'type' => self::faker()->text(255),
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
