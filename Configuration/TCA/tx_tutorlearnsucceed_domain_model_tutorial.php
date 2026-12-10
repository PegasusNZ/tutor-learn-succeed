<?php

declare(strict_types=1);

$ll = 'LLL:EXT:tutor_learn_succeed/Resources/Private/Language/locallang_db.xlf:tx_tutorlearnsucceed_domain_model_tutorial';

return [
    'ctrl' => [
        'title' => $ll,
        'label' => 'name',
        'label_alt' => 'topic',
        'tstamp' => 'tstamp',
        'crdate' => 'crdate',
        'delete' => 'deleted',
        'sortby' => 'sorting',
        'searchFields' => 'name,topic',
        'enablecolumns' => ['disabled' => 'hidden'],
        'typeicon_classes' => ['default' => 'tx-tutorlearnsucceed'],
    ],
    'types' => [
        '1' => ['showitem' => 'name, topic, duration, --palette--;;counts, --div--;' . $ll . '.tab.lessons, lessons, --div--;' . $ll . '.tab.closing, closing_text, --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:access, hidden'],
    ],
    'palettes' => [
        'counts' => ['label' => $ll . '.palette.counts', 'showitem' => 'steps, questions, correct'],
    ],
    'columns' => [
        'name' => [
            'label' => $ll . '.name',
            'config' => ['type' => 'input', 'size' => 50, 'max' => 255, 'required' => true],
        ],
        'topic' => [
            'label' => $ll . '.topic',
            'config' => ['type' => 'input', 'size' => 50, 'max' => 255],
        ],
        'duration' => [
            'label' => $ll . '.duration',
            'description' => $ll . '.duration.description',
            'config' => ['type' => 'datetime', 'format' => 'time', 'default' => 0],
        ],
        'steps' => [
            'label' => $ll . '.steps',
            'description' => $ll . '.auto',
            'config' => ['type' => 'number', 'readOnly' => true, 'default' => 0],
        ],
        'questions' => [
            'label' => $ll . '.questions',
            'description' => $ll . '.auto',
            'config' => ['type' => 'number', 'readOnly' => true, 'default' => 0],
        ],
        'correct' => [
            'label' => $ll . '.correct',
            'description' => $ll . '.correct.description',
            'config' => ['type' => 'number', 'range' => ['lower' => 0], 'default' => 0],
        ],
        'closing_text' => [
            'label' => $ll . '.closing_text',
            'description' => $ll . '.closing_text.description',
            'config' => ['type' => 'text', 'enableRichtext' => true, 'rows' => 6],
        ],
        'lessons' => [
            'label' => $ll . '.lessons',
            'config' => [
                'type' => 'inline',
                'foreign_table' => 'tx_tutorlearnsucceed_domain_model_lesson',
                'foreign_field' => 'tutorial',
                'foreign_sortby' => 'sorting',
                'appearance' => [
                    'collapseAll' => true,
                    'expandSingle' => true,
                    'useSortable' => true,
                    'showPossibleLocalizationRecords' => true,
                    'newRecordLinkTitle' => $ll . '.lessons.new',
                ],
            ],
        ],
    ],
];
