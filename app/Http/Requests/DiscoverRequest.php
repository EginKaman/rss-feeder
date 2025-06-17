<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DiscoverRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'url' => ['bail', 'required', 'url:http,https'],
        ];
    }
}
