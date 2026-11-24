<?php

namespace SchantlDev\Newsletter\Blueprints;

use Statamic\Facades\Blueprint;

class SettingsBlueprint extends Blueprint
{
    public static function make(): \Statamic\Fields\Blueprint
    {
        return Blueprint::make()->setContents([
            'tabs' => [
                __('newsletter::addon.settings_tab_general') => [
                    'sections' => [
                        'main' => [
                            'fields' => [
                                [
                                    'handle' => 'send_from_name',
                                    'field'  => [
                                        'type' => 'text',
                                        'display' => __('newsletter::addon.settings_mail_name'),
                                        'validate' => 'required|min:3',
                                    ],
                                ],
                                [
                                    'handle' => 'send_from_email',
                                    'field'  => [
                                        'type' => 'text',
                                        'display' => __('newsletter::addon.settings_mail_from'),
                                        'instructions' => __('newsletter::addon.settings_mail_from_desc'),
                                        'validate' => 'required|email|min:3',
                                    ],
                                ],
                                [
                                    'handle' => 'return_path',
                                    'field'  => [
                                        'type' => 'text',
                                        'display' => __('newsletter::addon.settings_return_path'),
                                        'instructions' => __('newsletter::addon.settings_return_path_desc'),
                                        'validate' => 'email',
                                    ],
                                ],
                            ],
                        ],
                        'pages' => [
                            'fields' => [
                                [
                                    'handle' => 'subscribe_page',
                                    'field'  => [
                                        'type' => 'entries',
                                        'max_items' => 1,
                                        'display' => __('newsletter::subscriber.subscribe_page'),
                                        'instructions' => __('newsletter::subscriber.subscribe_page_desc'),
                                    ],
                                ],
                                [
                                    'handle' => 'subscribe_success_page',
                                    'field'  => [
                                        'type' => 'entries',
                                        'max_items' => 1,
                                        'display' => __('newsletter::subscriber.subscribe_success_page'),
                                        'instructions' => __('newsletter::subscriber.subscribe_success_page_desc'),
                                    ],
                                ],
                                [
                                    'handle' => 'manage_page',
                                    'field'  => [
                                        'type' => 'entries',
                                        'max_items' => 1,
                                        'display' => __('newsletter::subscriber.manage_page'),
                                        'instructions' => __('newsletter::subscriber.manage_page_desc'),
                                    ],
                                ],
                                [
                                    'handle' => 'unsubscribe_success_page',
                                    'field'  => [
                                        'type' => 'entries',
                                        'max_items' => 1,
                                        'display' => __('newsletter::subscriber.unsubscribe_success_page'),
                                        'instructions' => __('newsletter::subscriber.unsubscribe_success_page_desc'),
                                    ],
                                ],
                            ]
                        ]
                    ],
                ],
                __('newsletter::addon.settings_tab_double_opt_in') => [
                    'sections' => [
                        'main' => [
                            'fields' => [
                                [
                                    'handle' => 'double_opt_in',
                                    'field'  => [
                                        'type' => 'toggle',
                                        'display' => __('newsletter::addon.settings_double_opt_in'),
                                        'instructions' => __('newsletter::addon.settings_double_opt_in_desc'),
                                    ],
                                ],
                                [
                                    'handle' => 'double_opt_in_subject',
                                    'field'  => [
                                        'type' => 'text',
                                        'display' => __('newsletter::newsletter.subject'),
                                    ],
                                ],
                                [
                                    'handle' => 'double_opt_in_content',
                                    'field' => [
                                        'full_width_setting' => true,
                                        'type' => 'group',
                                        'display' => '',
                                        'fullscreen' => false,
                                        'border' => false,
                                        'fields' => [
                                            ['import' => 'newsletter::newsletter_builder'],
                                        ],
                                    ],
                                ],
                            ],
                        ]
                    ],
                ],
                __('newsletter::addon.settings_tab_layout_fields') => [
                    'sections' => [
                        'main' => [
                            'display' => __('newsletter::addon.settings_layout_display'),
                            'instructions' => __('newsletter::addon.settings_layout_instructions'),
                            'fields' => [
                                [
                                    'handle' => 'layout',
                                    'field' => [
                                        'full_width_setting' => true,
                                        'type' => 'group',
                                        'display' => '',
                                        'fullscreen' => false,
                                        'border' => false,
                                        'fields' => [
                                            ['import' => 'newsletter::layout'],
                                        ],
                                    ],
                                ],
                            ],
                        ]
                    ],
                ],
            ],
        ]);
    }
}
