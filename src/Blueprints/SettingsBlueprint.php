<?php

namespace SchantlDev\Newsletter\Blueprints;

use Statamic\Facades\Blueprint;

class SettingsBlueprint extends Blueprint
{
    public static function make(): \Statamic\Fields\Blueprint
    {
        return Blueprint::make()->setContents([
            'sections' => [
                'main' => [
                    'fields' => [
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
                        [
                            'handle' => 'double_opt_in',
                            'field'  => [
                                'type' => 'toggle',
                                'display' => __('newsletter::addon.settings_double_opt_in'),
                                'instructions' => __('newsletter::addon.settings_double_opt_in_desc'),
                            ],
                        ],
                    ],
                ]
            ],
        ]);
    }
}
