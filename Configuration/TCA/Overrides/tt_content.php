<?php

declare(strict_types=1);

use TYPO3\CMS\Extbase\Utility\ExtensionUtility;

defined('TYPO3') or die();

$ll = 'LLL:EXT:tutor_learn_succeed/Resources/Private/Language/locallang_db.xlf:plugin.tutorial';
ExtensionUtility::registerPlugin(
    'TutorLearnSucceed',
    'Tutorial',
    $ll,
    'tx-tutorlearnsucceed',
    'Tutor-learn-succeed',
    $ll . '.description',
    'FILE:EXT:tutor_learn_succeed/Configuration/FlexForms/Tutorial.xml',
);
