<?php

namespace App\Factory;

use App\Entity\Droid;
use Zenstruck\Foundry\Persistence\PersistentProxyObjectFactory;

/**
 * @extends PersistentProxyObjectFactory<Droid>
 */
final class DroidFactory extends PersistentProxyObjectFactory
{
    private const DROID_NAMES = [
        'R2-D2', 'C-3PO', 'BB-8', 'ZZZ-123',
    ];

    private const DROID_FUNCTIONS = [
        'astromech',
        'protocol',
        'astromech',
        'assassin',
        'sleeper',
    ];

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
        return Droid::class;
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
            'name' => self::faker()->randomElement(self::DROID_NAMES),
            'primaryFunction' => self::faker()->randomElement(self::DROID_FUNCTIONS),
        ];
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#initialization
     */
    #[\Override]
    protected function initialize(): static
    {
        return $this
            // ->afterInstantiate(function(Droid $droid): void {})
        ;
    }
}
