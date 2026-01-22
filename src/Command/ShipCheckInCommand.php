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
    name: 'app:ship:check-in',
    description: 'Check-in a ship.',
)]
class ShipCheckInCommand extends Command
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
            $io->text(sprintf('Check-in starship: %s', $ship->getName()));
            if ($this->starshipStatusStateMachine->can($ship, 'check_in')) {
                $this->starshipStatusStateMachine->apply($ship, 'check_in');
                $this->em->flush();
                $io->success('Starship checked-in.');
                return Command::SUCCESS;
            }
        }

        return Command::FAILURE;
    }
}
