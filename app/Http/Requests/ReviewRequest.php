<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        $review = $this->route('review');

        return ! $review || $this->user()->can($this->isMethod('delete') ? 'delete' : 'update', $review);
    }

    public function rules(): array
    {
        return $this->isMethod('delete') ? [] : ['title' => 'required|string|max:120', 'body' => 'required|string|min:20|max:5000'];
    }
}
