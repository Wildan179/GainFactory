<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBodyMetricRequest;
use App\Models\BodyMetric;
use Illuminate\Support\Facades\Gate;

class BodyMetricController extends Controller
{
    public function store(StoreBodyMetricRequest $request)
    {
        BodyMetric::create($request->validated() + ['user_id' => $request->user()->id]);

        return redirect()->route('progress', ['tab' => 'body'])->with('status', 'Body weight saved.');
    }

    public function destroy(BodyMetric $bodyMetric)
    {
        Gate::authorize('delete', $bodyMetric);

        $bodyMetric->delete();

        return redirect()->route('progress', ['tab' => 'body'])->with('status', 'Entry deleted.');
    }
}