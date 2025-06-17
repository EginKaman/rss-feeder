<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property string $title
 * @property string $icon
 * @property string $type
 * @property string $href
 */
class DiscoverResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'title' => $this->title,
            'icon'  => $this->icon,
            'type'  => $this->type,
            'href'  => $this->href,
        ];
    }
}
