<?php

namespace App\Http\Resources;

use TiMacDonald\JsonApi\JsonApiResource;

class ProfileResource extends JsonApiResource
{
    public $attributes = [
        'created_at',
    ];

    public $relationships = [
        'user',
    ];
}
