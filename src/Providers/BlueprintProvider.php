<?php

namespace SchantlDev\Newsletter\Providers;

use SchantlDev\Newsletter\Newsletter;
use Statamic\Fields\BlueprintRepository;
use Statamic\Yaml\Yaml;

class BlueprintProvider
{
    private const BLUEPRINT_NAME = Newsletter::CODE_NAME . '_mask';

    private $blueprint_repository;

    private $yaml_parser;

    public function __construct(BlueprintRepository $blueprint_repository, Yaml $yaml)
    {
        $this->blueprint_repository = $blueprint_repository;
        $this->yaml_parser = $yaml;
    }

    public function getBlueprint()
    {
        $this->ensureExists();

        return $this->blueprint_repository->find(self::BLUEPRINT_NAME);
    }

    public function ensureExists()
    {
        if ($this->hasDefaultBlueprint() === false) {
            $blueprint = $this->makeBlueprint();
            $blueprint->save();
        }
    }

    public function hasDefaultBlueprint()
    {
        $blueprint = $this->blueprint_repository->find(self::BLUEPRINT_NAME);

        return $blueprint === null ? false : true;
    }

    public function makeBlueprint()
    {
        $stub = file_get_contents(__DIR__ . '/../../resources/blueprints/newsletter.yaml');
        $contents = $this->yaml_parser->parse($stub);

        $blueprint = $this->blueprint_repository->make(self::BLUEPRINT_NAME);
        $blueprint->setContents($contents);

        return $blueprint;
    }
}
