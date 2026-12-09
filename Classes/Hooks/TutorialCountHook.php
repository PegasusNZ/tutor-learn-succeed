<?php

declare(strict_types=1);

namespace PegasusMediaIt\TutorLearnSucceed\Hooks;

use TYPO3\CMS\Core\Database\Connection;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Database\Query\Restriction\DeletedRestriction;
use TYPO3\CMS\Core\DataHandling\DataHandler;

/**
 * After a tutorial or its lessons are saved in the backend, stores how many
 * steps (lessons) and questions it has, so editors see the counts.
 */
final class TutorialCountHook
{
    private const TUTORIAL = 'tx_tutorlearnsucceed_domain_model_tutorial';
    private const LESSON = 'tx_tutorlearnsucceed_domain_model_lesson';

    public function __construct(private readonly ConnectionPool $connectionPool) {}

    public function processDatamap_afterAllOperations(DataHandler $dataHandler): void
    {
        $tutorials = [];
        foreach (array_keys($dataHandler->datamap[self::TUTORIAL] ?? []) as $id) {
            $tutorials[] = $this->resolve($dataHandler, $id);
        }
        foreach (array_keys($dataHandler->datamap[self::LESSON] ?? []) as $id) {
            $lesson = $this->resolve($dataHandler, $id);
            if ($lesson > 0) {
                $tutorials[] = $this->tutorialOfLesson($lesson);
            }
        }
        foreach (array_unique(array_filter($tutorials)) as $tutorial) {
            $this->recount($tutorial);
        }
    }

    private function resolve(DataHandler $dataHandler, int|string $id): int
    {
        return (int)($dataHandler->substNEWwithIDs[$id] ?? $id);
    }

    private function tutorialOfLesson(int $lesson): int
    {
        $query = $this->connectionPool->getQueryBuilderForTable(self::LESSON);
        $query->getRestrictions()->removeAll();
        return (int)$query->select('tutorial')
            ->from(self::LESSON)
            ->where($query->expr()->eq('uid', $query->createNamedParameter($lesson, Connection::PARAM_INT)))
            ->executeQuery()
            ->fetchOne();
    }

    private function recount(int $tutorial): void
    {
        $query = $this->connectionPool->getQueryBuilderForTable(self::LESSON);
        $query->getRestrictions()->removeAll()->add(new DeletedRestriction());
        $rows = $query->select('question', 'answer1', 'answer2', 'answer3')
            ->from(self::LESSON)
            ->where(
                $query->expr()->eq('tutorial', $query->createNamedParameter($tutorial, Connection::PARAM_INT)),
                $query->expr()->eq('hidden', 0),
            )
            ->executeQuery()
            ->fetchAllAssociative();

        $questions = 0;
        foreach ($rows as $row) {
            $answers = array_filter([$row['answer1'], $row['answer2'], $row['answer3']], static fn($a): bool => trim((string)$a) !== '');
            if (trim((string)$row['question']) !== '' && count($answers) >= 2) {
                $questions++;
            }
        }

        $this->connectionPool->getConnectionForTable(self::TUTORIAL)->update(
            self::TUTORIAL,
            ['steps' => count($rows), 'questions' => $questions],
            ['uid' => $tutorial],
        );
    }
}
