<?php

declare(strict_types=1);

use PegasusMediaIt\TutorLearnSucceed\Controller\TutorialController;
use PegasusMediaIt\TutorLearnSucceed\Hooks\TutorialCountHook;
use TYPO3\CMS\Extbase\Utility\ExtensionUtility;

defined('TYPO3') or die();

// Keep the Steps and Questions counts on a tutorial up to date when it or its lessons are saved.
$GLOBALS['TYPO3_CONF_VARS']['SC_OPTIONS']['t3lib/class.t3lib_tcemain.php']['processDatamapClass']['tutor_learn_succeed']
    = TutorialCountHook::class;

// The slideshow runs in the browser, so pages can be cached.
ExtensionUtility::configurePlugin(
    'TutorLearnSucceed',
    'Tutorial',
    [TutorialController::class => 'show,list'],
    [],
    // Needed for TYPO3 13, where the default is the old "list_type" plugin.
    ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT,
);
