<?php

declare(strict_types=1);

$ll = 'LLL:EXT:tutor_learn_succeed/Resources/Private/Language/locallang_db.xlf:tx_tutorlearnsucceed_domain_model_lesson';

return [
    'ctrl' => [
        'title' => $ll,
        'label' => 'title',
        'tstamp' => 'tstamp',
        'crdate' => 'crdate',
        'delete' => 'deleted',
        'sortby' => 'sorting',
        'hideTable' => true,
        'enablecolumns' => ['disabled' => 'hidden'],
        'typeicon_classes' => ['default' => 'mimetypes-x-content-text-media'],
    ],
    'types' => [
        '1' => ['showitem' => 'title, description, key_point, tip, --div--;' . $ll . '.tab.media, image, media, --div--;' . $ll . '.tab.question, question, answer1, answer2, answer3, correct_answer, --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:access, hidden'],
    ],
    'columns' => [
        'tutorial' => [
            'config' => ['type' => 'passthrough'],
        ],
        'hidden' => [
            'label' => 'LLL:EXT:core/Resources/Private/Language/locallang_general.xlf:LGL.hidden',
            'config' => ['type' => 'check', 'renderType' => 'checkboxToggle'],
        ],
        'title' => [
            'label' => $ll . '.title',
            'config' => ['type' => 'input', 'size' => 50, 'max' => 255, 'required' => true],
        ],
        'description' => [
            'label' => $ll . '.description',
            'config' => ['type' => 'text', 'enableRichtext' => true, 'rows' => 8],
        ],
        'key_point' => [
            'label' => $ll . '.key_point',
            'config' => ['type' => 'input', 'size' => 60, 'max' => 500],
        ],
        'tip' => [
            'label' => $ll . '.tip',
            'config' => ['type' => 'text', 'rows' => 3],
        ],
        'image' => [
            'label' => $ll . '.image',
            'config' => [
                'type' => 'file',
                'allowed' => 'common-image-types',
                'maxitems' => 1,
                'relationship' => 'manyToOne',
            ],
        ],
        'media' => [
            'label' => $ll . '.media',
            'description' => $ll . '.media.description',
            'config' => [
                'type' => 'file',
                'allowed' => 'mp4,webm,ogg,ogv,mp3,m4a,wav,youtube,vimeo',
                'maxitems' => 1,
                'relationship' => 'manyToOne',
            ],
        ],
        'question' => [
            'label' => $ll . '.question',
            'description' => $ll . '.question.description',
            'config' => ['type' => 'text', 'rows' => 2],
        ],
        'answer1' => [
            'label' => $ll . '.answer1',
            'config' => ['type' => 'input', 'size' => 60, 'max' => 255],
        ],
        'answer2' => [
            'label' => $ll . '.answer2',
            'config' => ['type' => 'input', 'size' => 60, 'max' => 255],
        ],
        'answer3' => [
            'label' => $ll . '.answer3',
            'config' => ['type' => 'input', 'size' => 60, 'max' => 255],
        ],
        'correct_answer' => [
            'label' => $ll . '.correct_answer',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'items' => [
                    ['label' => $ll . '.answer1', 'value' => 1],
                    ['label' => $ll . '.answer2', 'value' => 2],
                    ['label' => $ll . '.answer3', 'value' => 3],
                ],
                'default' => 1,
            ],
        ],
    ],
];
