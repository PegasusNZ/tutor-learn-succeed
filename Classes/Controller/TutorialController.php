<?php

declare(strict_types=1);

namespace PegasusMediaIt\TutorLearnSucceed\Controller;

use PegasusMediaIt\TutorLearnSucceed\Domain\Model\Tutorial;
use PegasusMediaIt\TutorLearnSucceed\Domain\Repository\TutorialRepository;
use Psr\Http\Message\ResponseInterface;
use TYPO3\CMS\Extbase\Http\ForwardResponse;
use TYPO3\CMS\Extbase\Mvc\Controller\ActionController;

class TutorialController extends ActionController
{
    public function __construct(private readonly TutorialRepository $tutorialRepository) {}

    /**
     * Shows the tutorial chosen in the plugin, or the one picked from the list.
     * With neither, lists the tutorials in the records folder.
     */
    public function showAction(?Tutorial $tutorial = null): ResponseInterface
    {
        $chosen = (int)($this->settings['tutorial'] ?? 0);
        if ($chosen > 0) {
            $tutorial = $this->tutorialRepository->findAnywhere($chosen);
        }
        if ($tutorial === null) {
            if ($chosen > 0) {
                return $this->htmlResponse('<div class="tls"><p>This tutorial is not available.</p></div>');
            }
            return new ForwardResponse('list');
        }
        $this->view->assignMultiple([
            'tutorial' => $tutorial,
            'fromList' => $chosen === 0,
            'heading' => $this->headingSettings(),
        ]);
        return $this->htmlResponse();
    }

    /**
     * Takes the content element's own header settings (Type, Alignment and, where the
     * site package adds it, Header Class) so the tutorial titles follow them.
     */
    private function headingSettings(): array
    {
        $data = $this->request->getAttribute('currentContentObject')?->data ?? [];
        $layout = (int)($data['header_layout'] ?? 0);
        $level = $layout >= 1 && $layout <= 5 ? $layout : 2;
        $position = (string)($data['header_position'] ?? '');
        return [
            // "Hidden" hides the tutorial name; step titles still show.
            'hideName' => $layout === 100,
            'level' => $level,
            'subLevel' => min($level + 1, 6),
            'align' => in_array($position, ['left', 'center', 'right'], true) ? 'tls-align-' . $position : '',
            'class' => trim((string)($data['header_class'] ?? '')),
        ];
    }

    public function listAction(): ResponseInterface
    {
        $this->view->assign('tutorials', $this->tutorialRepository->findAll());
        return $this->htmlResponse();
    }
}
