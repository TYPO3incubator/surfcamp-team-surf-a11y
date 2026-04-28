<?php

namespace SURFCAMP\Surfa11y\Service;

use Doctrine\DBAL\ParameterType;
use SURFCAMP\Surfa11y\Domain\Model\Issue;
use SURFCAMP\Surfa11y\Domain\Model\Node;
use SURFCAMP\Surfa11y\Domain\Model\Scan;
use SURFCAMP\Surfa11y\Domain\Model\Tag;
use SURFCAMP\Surfa11y\Domain\Repository\IssueRepository;
use SURFCAMP\Surfa11y\Domain\Repository\NodeRepository;
use SURFCAMP\Surfa11y\Domain\Repository\PageQueueRepository;
use SURFCAMP\Surfa11y\Domain\Repository\ScanRepository;
use SURFCAMP\Surfa11y\Domain\Repository\TagRepository;
use TYPO3\CMS\Core\Configuration\ExtensionConfiguration;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\DataHandling\DataHandler;
use TYPO3\CMS\Core\Http\RequestFactory;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Extbase\Persistence\Generic\PersistenceManager;
use TYPO3\CMS\Extbase\Persistence\ObjectStorage;

class PageQueueService
{
    private array $extConf = [];

    public function __construct(
        private readonly ConnectionPool $connectionPool,
        private readonly PersistenceManager $persistenceManager,
        private readonly PageQueueRepository $pageQueueRepository,
        private readonly TagRepository $tagRepository,
        private readonly ScanRepository $scanRepository,
        private readonly NodeRepository $nodeRepository,
        private readonly IssueRepository $issueRepository,
        private readonly RequestFactory $requestFactory,
        private readonly ExtensionConfiguration $extensionConfiguration,
    ) {
        $this->extConf = $this->extensionConfiguration->get('surfa11y');
    }

    public function workOne(): bool
    {
        $pageItem = $this->pageQueueRepository->findNext();
        if (!$pageItem) {
            return true;
        }

        $results = $this->fetchScannerResults($pageItem->getUrl());
        if($results === null) return false;
        if(count($results) === 0) return false;

        $results = $results[0];

        $this->removePreviousResults('tx_surfa11y_domain_model_issue', $pageItem->getPage());
        $this->removePreviousResults('tx_surfa11y_domain_model_node', $pageItem->getPage());
        $this->removePreviousResults('tx_surfa11y_domain_model_tag');
        
        foreach (['violations', 'incomplete'] as $issueType) {
            foreach ($results[$issueType] as $issueData) {
                $tags = new ObjectStorage();
            
                foreach($issueData['tags'] as $tagData) {
                    /** @var Tag $tag */
                    $tag = $this->tagRepository->findOneBy(['name' => $tagData]);
                    if($tag == null) {
                        $tag = new Tag();
                        $tag->setName($tagData);
                        $this->tagRepository->add($tag);
                    }
                    $tags->attach($tag);
                }

                /** @var Issue $issue */
                $issue = $this->issueRepository->findOneBy(['id' => $issueData['id'], 'page' => $pageItem->getPage()]);
                if($issue == null) {
                    $issue = new Issue();
                    $issue->setPage($pageItem->getPage());
                    $issue->setId($issueData['id'] ?? '');
                    $issue->setImpact($issueData['impact'] ?? '');
                    $issue->setDescription($issueData['description'] ?? '');
                    $issue->setHelp($issueData['help'] ?? '');
                    $issue->setHelpUrl($issueData['helpUrl'] ?? '');
                    $issue->setTags($tags);
                    $this->issueRepository->add($issue);
                }
                
                foreach($issueData['nodes'] as $nodeData) {
                    /** @var Node $node */
                    $node = $this->nodeRepository->findOneBy(['target' => $nodeData['target'][0], 'page' => $pageItem->getPage()]);
                    if($node == null) {
                        $node = new Node();
                        $node->setPage($pageItem->getPage());
                        $node->setImpact($nodeData['impact'] ?? '');
                        $node->setHtml($nodeData['html'] ?? '');
                        $node->addIssue($issue);

                        $target = '';

                        if(is_array($nodeData['target'][0])) {
                            $target = $nodeData['target'][0][0] ?? '';
                        }
                        else if(is_string($nodeData['target'][0])) {
                            $target = $nodeData['target'][0] ?? '';
                        }
                        $node->setTarget($target);

                        $this->nodeRepository->add($node);
                    }
                }
            }
        }

        $scan = new Scan();
        $scan->setPage($pageItem->getPage());
        $scan->setDate(new \DateTime());
        $scan->setPasses(count($results['passes'] ?? []));
        $scan->setViolations(count($results['violations'] ?? []));
        $scan->setIncomplete(count($results['incomplete'] ?? []));
        $this->scanRepository->add($scan);

        $this->pageQueueRepository->remove($pageItem);

        $this->persistenceManager->persistAll();

        return true;
    }

    public function removePreviousResults(string $tablename, ?int $page = null): void
    {
        $queryBuilder = $this->connectionPool->getQueryBuilderForTable($tablename);
        $queryBuilder->select('uid')
            ->from($tablename);

        if($page !== null) {
            $queryBuilder->andWhere(
                $queryBuilder->expr()->eq('page', $queryBuilder->createNamedParameter($page, ParameterType::INTEGER))
            );
        }

        $uids = $queryBuilder->executeQuery()->fetchFirstColumn();

        $cmds = [];
        foreach($uids as $uid) {
            $cmds[$uid] = [
                'delete' => 1,
            ];
        }
        
        $dataHandler = GeneralUtility::makeInstance(DataHandler::class);
        $dataHandler->start([], [
            $tablename => $cmds
        ]);
        $dataHandler->process_cmdmap();
    }

    private function fetchScannerResults(string $url): array | null
    {
        if($this->extConf['useHttp'] == 1) {
            $url = str_replace('https://', 'http://', $url);
        } else {
            $url = str_replace('http://', 'https://', $url);
        }

        $response = $this->requestFactory->request($this->extConf['scannerUrl'], 'POST', [
            'body' => json_encode(['urls' => [$url]]),
            'headers' => [
                'Cache-Control' => 'no-cache',
                'Content-Type' => 'application/json',
            ],
        ]);

        if ($response->getStatusCode() !== 200) {
            return null;
        }

        if ($response->getHeaderLine('Content-Type') !== 'application/json') {
            return null;
        }

        $content = $response->getBody()->getContents();
        return json_decode($content, true);
    }
}