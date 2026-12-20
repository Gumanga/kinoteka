<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RatingRequest extends FormRequest
{
    public function rules(): array
    {
        return $this->isMethod('delete') ? [] : ['score' => 'required|integer|between:1,10'];
    }
}
