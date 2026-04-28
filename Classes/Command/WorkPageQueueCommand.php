<?php

declare(strict_types=1);

namespace SURFCAMP\Surfa11y\Command;

use SURFCAMP\Surfa11y\Service\PageQueueService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'surfa11y:work-page-queue',
    description: 'Processes the page queue for accessibility checks.',
)]
class WorkPageQueueCommand extends Command
{
    private SymfonyStyle $io;

    public function __construct(
        private readonly PageQueueService $pageQueueService,
        ?string $name = null
    ) {
        parent::__construct($name);
    }

    protected function configure(): void
    {
        $this->addOption(
            'count',
            'c',
            InputOption::VALUE_OPTIONAL,
            'Number of pages to process from the queue. Defaults to 1.',
            1
        );
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->io = new SymfonyStyle($input, $output);
        $this->io->title('Process Page Queue');
        
        $count = (int) ($input->getOption('count') ?? 1);
        
        $this->io->progressStart($count);
        foreach(range(1, $count) as $i) {
            $this->pageQueueService->workOne();
            $this->io->progressAdvance();
        }
        $this->io->progressFinish();

        
        $this->io->success('finished!');
        return Command::SUCCESS;
    }
}
