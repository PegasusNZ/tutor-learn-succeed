<?php

declare(strict_types=1);

namespace PegasusMediaIt\TutorLearnSucceed\Domain\Model;

use TYPO3\CMS\Extbase\Domain\Model\FileReference;
use TYPO3\CMS\Extbase\DomainObject\AbstractEntity;

class Lesson extends AbstractEntity
{
    protected string $title = '';
    protected string $description = '';
    protected string $keyPoint = '';
    protected string $tip = '';
    protected string $question = '';
    protected string $answer1 = '';
    protected string $answer2 = '';
    protected string $answer3 = '';
    protected int $correctAnswer = 1;

    protected ?FileReference $image = null;
    protected ?FileReference $media = null;

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getKeyPoint(): string
    {
        return $this->keyPoint;
    }

    public function getTip(): string
    {
        return $this->tip;
    }

    public function getQuestion(): string
    {
        return $this->question;
    }

    public function getCorrectAnswer(): int
    {
        return $this->correctAnswer;
    }

    public function getImage(): ?FileReference
    {
        return $this->image;
    }

    public function getMedia(): ?FileReference
    {
        return $this->media;
    }

    /** 'video' (files, YouTube, Vimeo), 'audio', or '' when there is no media. */
    public function getMediaKind(): string
    {
        if ($this->media === null) {
            return '';
        }
        $mimeType = (string)$this->media->getOriginalResource()->getMimeType();
        return str_starts_with($mimeType, 'audio/') ? 'audio' : 'video';
    }

    /**
     * The "Autoplay" box on the video's file properties. TYPO3 would mute an autoplaying video,
     * so the slideshow starts it itself, with sound, when the step opens.
     */
    public function getMediaAutoplay(): bool
    {
        return $this->media !== null && (bool)$this->media->getOriginalResource()->getProperty('autoplay');
    }

    /**
     * Videos saved by Apple tools are often marked "video/quicktime", even as .mp4. TYPO3 then renders
     * them as an image, which only Safari shows. The template plays these with its own video tag.
     */
    public function getMediaIsQuickTime(): bool
    {
        return $this->media !== null && $this->media->getOriginalResource()->getMimeType() === 'video/quicktime';
    }

    public function getMediaUrl(): string
    {
        return $this->media !== null ? (string)$this->media->getOriginalResource()->getPublicUrl() : '';
    }

    /** Non-empty answers, keyed by their number (1-3). */
    public function getAnswers(): array
    {
        return array_filter(
            [1 => trim($this->answer1), 2 => trim($this->answer2), 3 => trim($this->answer3)],
            static fn(string $answer): bool => $answer !== '',
        );
    }

    /** A step asks a question only when the question and at least two answers are filled in. */
    public function getAsksQuestion(): bool
    {
        return trim($this->question) !== '' && count($this->getAnswers()) >= 2;
    }

    public function getCorrectAnswerText(): string
    {
        return $this->getAnswers()[$this->correctAnswer] ?? '';
    }
}
