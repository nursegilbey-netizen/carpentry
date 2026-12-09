<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Attachment extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['metadata_stripped' => 'boolean', 'marked_up' => 'boolean'];
    }

    public function owner(): MorphTo
    {
        return $this->morphTo();
    }
}
