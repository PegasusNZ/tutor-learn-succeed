<?php

declare(strict_types=1);

use TYPO3\CMS\Core\Information\Typo3Version;
use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Extbase\Utility\ExtensionUtility;

defined('TYPO3') or die();

$ll = 'LLL:EXT:tutor_learn_succeed/Resources/Private/Language/locallang_db.xlf:plugin.tutorial';
$flexForm = 'FILE:EXT:tutor_learn_succeed/Configuration/FlexForms/Tutorial.xml';

if (GeneralUtility::makeInstance(Typo3Version::class)->getMajorVersion() >= 14) {
    // TYPO3 14: the FlexForm is passed straight to registerPlugin().
    ExtensionUtility::registerPlugin('TutorLearnSucceed', 'Tutorial', $ll, 'tx-tutorlearnsucceed', 'Tutor-learn-succeed', $ll . '.description', $flexForm);
} else {
    // TYPO3 13: register the FlexForm and its Plugin tab separately.
    $cType = ExtensionUtility::registerPlugin('TutorLearnSucceed', 'Tutorial', $ll, 'tx-tutorlearnsucceed', 'Tutor-learn-succeed', $ll . '.description');
    ExtensionManagementUtility::addPiFlexFormValue('*', $flexForm, $cType);
    ExtensionManagementUtility::addToAllTCAtypes(
        'tt_content',
        '--div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:plugin, pi_flexform',
        $cType,
        'after:palette:headers',
    );
}
