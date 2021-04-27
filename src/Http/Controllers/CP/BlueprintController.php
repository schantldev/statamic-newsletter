<?php

namespace SchantlDev\Newsletter\Http\Controllers\CP;

use Illuminate\Http\Request;
use Statamic\Http\Controllers\CP\CpController;
use Statamic\Http\Controllers\CP\Fields\ManagesBlueprints;
use SchantlDev\Newsletter\Providers\BlueprintProvider;

class BlueprintController extends CpController
{
    use ManagesBlueprints;

    /**
     * @var BlueprintProvider|null
     */
    private $blueprint_provider = null;

    public function __construct(Request $request, BlueprintProvider $blueprint_provider)
    {
        parent::__construct($request);
        $this->blueprint_provider = $blueprint_provider;
    }

    public function edit()
    {
        $blueprint = $this->blueprint_provider->getBlueprint();

        return view('newsletter::cp.blueprints.edit', [
            'blueprint' => $blueprint,
            'blueprintVueObject' => $this->toVueObject($blueprint)
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'sections' => 'array'
        ]);

        $this->updateBlueprint($request, $this->blueprint_provider->getBlueprint());
    }
}
