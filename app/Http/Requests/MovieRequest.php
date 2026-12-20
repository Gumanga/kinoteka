<?php

namespace App\Http\Requests;

use App\Models\Movie;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MovieRequest extends FormRequest
{
    public function rules(): array
    {
        $movie = $this->route('movie') ?? new Movie;
        $prefix = $movie->exists ? 'sometimes|required|' : 'required|';

        return ['title' => $prefix.'string|max:255',
            'slug' => [($movie->exists ? 'sometimes' : 'required'),
                'alpha_dash',
                'max:255', Rule::unique('movies')->ignore($movie)],
            'year' => $prefix.'integer|between:1888,2100',
            'duration_min' => $prefix.'integer|between:1,65535',
            'country' => $prefix.'string|max:255',
            'director' => $prefix.'string|max:255',
            'description' => $prefix.'string|max:10000',
            'original_title' => 'nullable|string|max:255',
            'genre_ids' => 'array',
            'genre_ids.*' => 'integer|distinct|exists:genres,id',
            'trailer_url' => 'nullable|url:http,https|max:255',
            'poster' => ['nullable', 'string', 'max:255', 'regex:~^(images|storage)/(?:[\w-]+/)*[\w-]+\.(?:png|webp|jpe?g|svg)$~']];
    }
}
