<?php

declare(strict_types=1);

namespace PegasusMediaIt\TutorLearnSucceed\Domain\Model;

use TYPO3\CMS\Extbase\DomainObject\AbstractEntity;
use TYPO3\CMS\Extbase\Persistence\ObjectStorage;

class Tutorial extends AbstractEntity
{
    protected string $name = '';
    protected string $topic = '';
    /** Seconds, as stored by the backend time field. */
    protected int $duration = 0;
    protected int $steps = 0;
    protected int $questions = 0;
    /** Correct answers needed to pass; 0 means no target. */
    protected int $correct = 0;
    /** Shown on the end screen, e.g. what the user has achieved. */
    protected string $closingText = '';

    /** @var ObjectStorage<Lesson> */
    protected ObjectStorage $lessons;

    public function __construct()
    {
        $this->initializeObject();
    }

    public function initializeObject(): void
    {
        $this->lessons ??= new ObjectStorage();
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getTopic(): string
    {
        return $this->topic;
    }

    public function getDuration(): int
    {
        return $this->duration;
    }

    public function getDurationMinutes(): int
    {
        return (int)round($this->duration / 60);
    }

    /** Counted from the lessons, so it is right even before the stored count is refreshed. */
    public function getSteps(): int
    {
        return $this->lessons->count();
    }

    public function getQuestions(): int
    {
        $count = 0;
        foreach ($this->lessons as $lesson) {
            $count += $lesson->getAsksQuestion() ? 1 : 0;
        }
        return $count;
    }

    public function getCorrect(): int
    {
        return $this->correct;
    }

    /** The pass target, never more than the number of questions. */
    public function getTarget(): int
    {
        return min($this->correct, $this->getQuestions());
    }

    public function getClosingText(): string
    {
        return $this->closingText;
    }

    /** @return ObjectStorage<Lesson> */
    public function getLessons(): ObjectStorage
    {
        return $this->lessons;
    }
}
