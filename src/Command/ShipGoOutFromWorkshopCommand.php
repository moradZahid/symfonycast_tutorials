<?php

namespace App\Command;

use App\Repository\StarshipRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\Workflow\WorkflowInterface;

#[AsCommand(
    name: 'app:ship:go-out-from-workshop',
    description: 'Move a ship out from the workshop.',
)]
class ShipGoOutFromWorkshopCommand extends Command
{
    public function __construct(
        private StarshipRepository $starshipRepository,
        private EntityManagerInterface $em,
        private WorkflowInterface $starshipStatusStateMachine,
    )
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument('slug', InputArgument::REQUIRED, 'The slug of the starship.')
        ;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $slug = $input->getArgument('slug');

        if ($slug) {
            $ship = $this->starshipRepository->findOneBy(['slug' => $slug]);
            if (!$ship) {
                $io->error('Starship not found.');

                return Command::FAILURE;
            }
            $io->text(sprintf('Checking reparation for starship %s over' , $ship->getName()));
            if ($this->starshipStatusStateMachine->can($ship, 'go_out_from_workshop')) {
                $this->starshipStatusStateMachine->apply($ship, 'go_out_from_workshop');
                $this->em->flush();
                $io->success('Starship is moved out from the workshop.');
                return Command::SUCCESS;
            }
        }

        return Command::FAILURE;
    }
}
