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
        ]);
        return $this->htmlResponse();
    }

    public function listAction(): ResponseInterface
    {
        $this->view->assign('tutorials', $this->tutorialRepository->findAll());
        return $this->htmlResponse();
    }
}
