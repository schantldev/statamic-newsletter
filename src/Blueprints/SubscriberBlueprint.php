<?php

namespace SchantlDev\Newsletter\Blueprints;

use Statamic\Facades\Blueprint;

class SubscriberBlueprint extends Blueprint
{
    public function __invoke()
    {
        return Blueprint::make()->setContents([
            'sections' => [
                'main' => [
                    'fields' => [
                        [
                            'handle' => 'email',
                            'field'  => [
                                'type'     => 'text',
                                'width'    => '50',
                                'display'  => __('newsletter::subscriber.email'),
                                'validate' => 'required|email|min:3',
                            ],
                        ],
                        [
                            'handle' => 'site_handle',
                            'field'  => [
                                'type'         => 'sites',
                                'mode'          => 'select',
                                'max_items'          => 1,
                                'width'         => '50',
                                'display'      => __('newsletter::subscriber.site_handle'),
                                'validate'      => 'required',
                            ],
                        ],
                        [
                            'handle' => 'tester',
                            'field'  => [
                                'type'         => 'toggle',
                                'width'         => '50',
                                'display'      => __('newsletter::subscriber.tester'),
                            ],
                        ],
                        [
                            'handle' => 'active',
                            'field'  => [
                                'type'         => 'toggle',
                                'width'         => '50',
                                'display'      => __('newsletter::subscriber.active'),
                            ],
                        ],
                    ],
                ],
            ],
        ]);
    }
}
