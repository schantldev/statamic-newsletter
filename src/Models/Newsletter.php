<?php

namespace SchantlDev\Newsletter\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'subject',
    'newsletter_builder',
    'sendout_settings',
    'sent_at',
    'sendout_count',
    'created_at',
    'updated_at',
    'deleted_at']
)]
class Newsletter extends Model
{
    use SoftDeletes;

    public function casts(): array
    {
        return [
            'newsletter_builder' => 'array',
            'sendout_settings' => 'array',
            'sent_at' => 'datetime',
        ];
    }
}
