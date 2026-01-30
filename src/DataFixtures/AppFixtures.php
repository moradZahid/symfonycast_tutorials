<?php

namespace App\DataFixtures;

use App\Entity\Droid;
use App\Entity\Starship;
use App\Entity\StarshipDroid;
use App\Entity\StarshipStatusEnum;
use App\Factory\DroidFactory;
use App\Factory\StarshipFactory;
use App\Factory\StarshipPartFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // $product = new Product();
        // $manager->persist($product);
        $droidData = [
            ['IHOP-123', 'Pancake chef'],
            ['D-3P0', 'C-3PO\'s voice coach'],
            ['BONK-5000', 'Comedy sidekick'],
        ];
        $ship = StarshipFactory::createOne([
            'name' => 'USS LeafyCruiser (NCC-0001)',
            'class' => 'Garden',
            'captain' => 'Jean-Luc Pickles',
            'status' => StarshipStatusEnum::IN_PROGRESS,
            'arrivedAt' => new \DateTimeImmutable('-1 day'),
        ])->_real();
        foreach ($droidData as $datum) {
            $starshipDroid = new StarshipDroid();
            $droid = new Droid();
            $droid->setName($datum[0]);
            $droid->setPrimaryFunction($datum[1]);
            $manager->persist($droid);
            $starshipDroid->setDroid($droid);
            $starshipDroid->setStarship($ship);
            $manager->persist($starshipDroid);
        }
        $manager->persist($ship);
        $manager->flush();
        StarshipFactory::createOne([
            'name' => 'USS Espresso (NCC-1234-C)',
            'class' => 'Latte',
            'captain' => 'James T. Quick!',
            'status' => StarshipStatusEnum::COMPLETED,
            'arrivedAt' => new \DateTimeImmutable('-1 week'),
        ]);
        StarshipFactory::createOne([
            'name' => 'USS Wanderlust (NCC-2024-W)',
            'class' => 'Delta Tourist',
            'captain' => 'Kathryn Journeyway',
            'status' => StarshipStatusEnum::WAITING,
            'arrivedAt' => new \DateTimeImmutable('-1 month'),
        ]);
        DroidFactory::createMany(100);
        StarshipFactory::createMany(100, fn() => [
            #'droids' => DroidFactory::randomRange(1, 5),
        ]);
        StarshipPartFactory::createMany(100);
    }
}
