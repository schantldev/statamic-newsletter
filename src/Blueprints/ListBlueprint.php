<?php

namespace SchantlDev\Newsletter\Blueprints;

use Statamic\Facades\Blueprint;

class ListBlueprint extends Blueprint
{
    public static function make(): \Statamic\Fields\Blueprint
    {
        return Blueprint::make()->setContents([
            'sections' => [
                'main' => [
                    'fields' => [
                        [
                            'handle' => 'name',
                            'field'  => [
                                'type' => 'text',
                                'width' => '50',
                                'display' => __('newsletter::list.name'),
                                'validate' => 'required',
                                'listable' => true,
                            ],
                        ],
                        [
                            'handle' => 'sites',
                            'field'  => [
                                'type' => 'sites',
                                'mode' => 'select',
                                'width' => '50',
                                'display' => __('newsletter::list.sites'),
                                'instructions' => __('newsletter::list.sites_instructions'),
                                'instructions_position' => 'below',
                                'listable' => false,
                            ],
                        ],
                        [
                            'handle' => 'description',
                            'field'  => [
                                'type' => 'textarea',
                                'width' => '100',
                                'display' => __('newsletter::list.description'),
                                'listable' => false,
                            ],
                        ],
                    ],
                ],
                'sidebar' => [
                    'fields' => [
                        [
                            'handle' => 'enforce_subscribe',
                            'field'  => [
                                'type' => 'toggle',
                                'display' => __('newsletter::list.enforce_subscribe'),
                                'instructions' => __('newsletter::list.enforce_subscribe_instructions'),
                                'instructions_position' => 'below',
                                'listable' => true,
                            ],
                        ],
                        [
                            'handle' => 'subscribers_count',
                            'field'  => [
                                'type' => 'integer',
                                'visibility' => 'read_only',
                                'display' => __('newsletter::subscriber.model_name_plural'),
                                'listable' => true,
                            ],
                        ],
                        [
                            'handle' => 'created_at',
                            'field'  => [
                                'type' => 'date',
                                'visibility' => 'read_only',
                                'display' => __('newsletter::list.created_at'),
                                'listable' => 'hidden',
                            ],
                        ],
                    ],
                ],
            ],
        ]);
    }
}
