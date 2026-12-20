<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePageRequest extends FormRequest
{
    public function rules(): array
    {
        $page = $this->route('page');

        return ['url' => ['alpha_dash', 'max:255', Rule::unique('maintexts')->ignore($page)], 'title' => 'string|max:255', 'body' => 'string'];
    }
}
