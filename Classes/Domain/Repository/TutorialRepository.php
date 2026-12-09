<?php

declare(strict_types=1);

namespace PegasusMediaIt\TutorLearnSucceed\Domain\Repository;

use PegasusMediaIt\TutorLearnSucceed\Domain\Model\Tutorial;
use TYPO3\CMS\Extbase\Persistence\QueryInterface;
use TYPO3\CMS\Extbase\Persistence\Repository;

/** @extends Repository<Tutorial> */
class TutorialRepository extends Repository
{
    protected $defaultOrderings = ['sorting' => QueryInterface::ORDER_ASCENDING];

    /** A tutorial chosen in the plugin can live in any folder. */
    public function findAnywhere(int $uid): ?Tutorial
    {
        $query = $this->createQuery();
        $query->getQuerySettings()->setRespectStoragePage(false);
        return $query->matching($query->equals('uid', $uid))->execute()->getFirst();
    }
}
