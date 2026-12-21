<?php

namespace App\Models;

use Illuminate\Database\Eloquent\MassPrunable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class MailLog extends Model
{
    use MassPrunable;

    public const UPDATED_AT = null;

    protected $guarded = [];

    public function related(): MorphTo
    {
        return $this->morphTo();
    }

    public function prunable()
    {
        return static::where('created_at', '<', now()->subYear());
    }
}
