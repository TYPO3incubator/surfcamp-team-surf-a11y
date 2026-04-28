<?php

declare(strict_types=1);

namespace SURFCAMP\Surfa11y\Command;

use SURFCAMP\Surfa11y\Domain\Repository\PageQueueRepository;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use TYPO3\CMS\Core\Http\RequestFactory;

#[AsCommand(
    name: 'surfa11y:scan',
    description: 'Runs the axe-core scanner against given URLs or the page queue (for local testing)'
)]
class ScanCommand extends Command
{
    private const DEFAULT_SCANNER_URL = 'http://surfa11y-scanner:3000';

    public function __construct(
        private readonly PageQueueRepository $pageQueueRepository,
        private readonly RequestFactory $requestFactory,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addArgument(
            'urls',
            InputArgument::OPTIONAL,
            'Comma-separated URLs to scan. If omitted, all URLs from the page queue are used.'
        );
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $urls = $this->resolveUrls($input->getArgument('urls'));

        if ($urls === []) {
            $output->writeln('<comment>No URLs to scan. Pass URLs as argument or enqueue pages via the backend first.</comment>');
            return Command::SUCCESS;
        }

        $scannerUrl = rtrim(getenv('SURFA11Y_SCANNER_URL') ?: self::DEFAULT_SCANNER_URL, '/') . '/scan';

        $output->writeln(sprintf('<info>Scanning %d URL(s) via %s...</info>', count($urls), $scannerUrl));

        try {
            $response = $this->requestFactory->request(
                $scannerUrl,
                'POST',
                [
                    'json' => ['urls' => $urls],
                ]
            );
        } catch (\Throwable $e) {
            $output->writeln('<error>Could not reach the scanner service: ' . $e->getMessage() . '</error>');
            $output->writeln(sprintf('<comment>Is the scanner running at %s?</comment>', $scannerUrl));
            return Command::FAILURE;
        }

        $results = json_decode((string)$response->getBody(), true);

        if (!is_array($results)) {
            $output->writeln('<error>Scanner returned unexpected output.</error>');
            return Command::FAILURE;
        }

        foreach ($results as $pageResult) {
            $this->renderPageResult($pageResult, $output);
        }

        return Command::SUCCESS;
    }

    private function resolveUrls(?string $argument): array
    {
        if ($argument !== null && $argument !== '') {
            return explode(',', $argument);
        }

        $urls = [];
        foreach ($this->pageQueueRepository->findAll() as $entry) {
            $urls[] = $entry->getUrl();
        }
        return $urls;
    }

    private function renderPageResult(array $pageResult, OutputInterface $output): void
    {
        $violations = $pageResult['violations'] ?? [];
        $passes = $pageResult['passes'] ?? [];
        $incomplete = $pageResult['incomplete'] ?? [];

        $output->writeln('');
        $output->writeln(sprintf('<info>%s</info>', $pageResult['url'] ?? 'unknown URL'));
        $output->writeln(sprintf(
            '  Violations: <error>%d</error>  Passes: <info>%d</info>  Incomplete: <comment>%d</comment>',
            count($violations),
            count($passes),
            count($incomplete),
        ));

        foreach ($violations as $violation) {
            $impact = $violation['impact'] ?? 'unknown';
            $output->writeln(sprintf(
                '  [<error>%s</error>] %s — %s (%d node(s))',
                strtoupper($impact),
                $violation['id'] ?? '',
                $violation['description'] ?? '',
                count($violation['nodes'] ?? []),
            ));
        }
    }
}
