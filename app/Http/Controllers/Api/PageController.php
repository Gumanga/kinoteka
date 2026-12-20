<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\CreatePageRequest;
use App\Http\Requests\UpdatePageRequest;
use App\Models\Maintext;

class PageController
{
    public function store(CreatePageRequest $request)
    {
        return response()->json(['data' => Maintext::create($request->validated())->only('id', 'url', 'title', 'body')], 201);
    }

    public function update(UpdatePageRequest $request, Maintext $page)
    {
        $page->update($request->validated());

        return ['data' => $page->only('id', 'url', 'title', 'body')];
    }

    public function destroy(Maintext $page)
    {
        $page->delete();

        return response()->noContent();
    }
}
