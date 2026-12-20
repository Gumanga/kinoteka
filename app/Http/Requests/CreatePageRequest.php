<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreatePageRequest extends FormRequest
{
    public function rules(): array
    {
        return ['url' => 'required|alpha_dash|unique:maintexts|max:255', 'title' => 'required|string|max:255', 'body' => 'required|string'];
    }
}
