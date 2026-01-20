<?php

namespace App\Controller;

use App\Entity\Starship;
use App\Repository\StarshipRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bridge\Twig\Command\DebugCommand;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Output\BufferedOutput;

class MainController extends AbstractController
{
    #[Route('/', name: 'app_homepage')]
    public function homepage(
        StarshipRepository $starshipRepository,
        #[Autowire(service: 'twig.command.debug')]
        DebugCommand $twigDebugCommand,
        #[Autowire(param: 'iss_location_cache_ttl')]
        $issLocationCacheTtl,
    ): Response
    {
        $input = new ArrayInput([]);
        $output = new BufferedOutput();
        $twigDebugCommand->run($input, $output);
        dump($output);
        dump($issLocationCacheTtl);
        $ships = $starshipRepository->findIncomplete();
        $myShip = $starshipRepository->findMyShip();

        return $this->render('main/homepage.html.twig', [
            'myShip' => $myShip,
            'ships' => $ships,
        ]);
    }
}
