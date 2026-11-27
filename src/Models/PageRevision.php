<?php

namespace Elearnac\PageBuilder\Models;

use Illuminate\Database\Eloquent\Model;

class PageRevision extends Model
{
    protected $table = 'page_builder_revisions';

    protected $guarded = ['id'];

    protected $casts = [
        'document' => 'array',
        'settings' => 'array',
        'block_count' => 'integer',
    ];
}
