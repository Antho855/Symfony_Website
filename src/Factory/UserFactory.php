<?php

namespace App\Factory;

use App\Entity\User;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Zenstruck\Foundry\Persistence\PersistentProxyObjectFactory;

/**
 * @extends PersistentProxyObjectFactory<User>
 */
final class UserFactory extends PersistentProxyObjectFactory
{
    private \Transliterator $transliterator;

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#factories-as-services
     *
     * @todo inject services if required
     */
    public function __construct(private ?UserPasswordHasherInterface $passwordHasher = null)
    {
        parent::__construct();
        $this->transliterator = \Transliterator::create('Any-Latin; Latin-ASCII');
    }

    #[\Override]
    public static function class(): string
    {
        return User::class;
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#model-factories
     *
     * @todo add your default values here
     */
    #[\Override]
    protected function defaults(): array|callable
    {
        $lastname = self::faker()->lastName();
        $firstname = self::faker()->firstName();

        return [
            'bio' => self::faker()->text(200),
            'educationLevel' => self::faker()->word(),
            'email' => $this->normalizeName($firstname).'.'.
                $this->normalizeName($lastname).'@'.self::faker()->domainName(),
            'firstName' => $firstname,
            'lastName' => $lastname,
            'password' => 'test',
            'phone' => self::faker()->phoneNumber(),
            'photo' => self::faker()->word(),
            'roles' => [],
            'university' => self::faker()->city(),
            'verifStatus' => self::faker()->boolean(20),
        ];
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#initialization
     */
    #[\Override]
    protected function initialize(): static
    {
        return $this
            ->afterInstantiate(function (User $user) {
                if (null !== $this->passwordHasher) {
                    $user->setPassword($this->passwordHasher->hashPassword($user, $user->getPassword()));
                }
            })
        ;
    }

    protected function normalizeName(string $name): string
    {
        return preg_replace(
            '/[ -.]/',
            '-',
            transliterator_transliterate(
                $this->transliterator,
                mb_strtolower($name)
            )
        );
    }
}
