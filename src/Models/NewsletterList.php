<?php

namespace SchantlDev\Newsletter\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['list_id', 'name', 'description', 'sites', 'enforce_subscribe'])]
class NewsletterList extends Model
{
    use SoftDeletes;
    public function casts(): array
    {
        return [
            'description' => 'array',
            'sites' => 'array',
        ];
    }

    public function subscribers(): BelongsToMany
    {
        return $this->belongsToMany(Subscriber::class);
    }
}
