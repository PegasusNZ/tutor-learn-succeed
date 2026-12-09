<?php

declare(strict_types=1);

defined('TYPO3') or die();

// For sites that use TypoScript template records instead of site sets.
\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addStaticFile(
    'tutor_learn_succeed',
    'Configuration/TypoScript',
    'Tutor-learn-succeed',
);
