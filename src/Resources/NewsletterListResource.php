<?php

namespace SchantlDev\Newsletter\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NewsletterListResource extends JsonResource
{
    protected array $columns;

    public function columns(array $columns): static
    {
        $this->columns = $columns;

        return $this;
    }

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'sites' => $this->for_sites,
            'enforce_subscribe' => $this->enforce_subscribe,
            'subscribers_count' => $this->whenCounted('subscribers'),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'edit_url' => cp_route('lists.edit', $this->id),
        ];
    }
}
