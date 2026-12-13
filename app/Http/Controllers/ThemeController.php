<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateThemeRequest;

class ThemeController extends Controller
{
    public function __invoke(UpdateThemeRequest $request)
    {
        $request->user()->update($request->validated());

        return response()->noContent();
    }
}