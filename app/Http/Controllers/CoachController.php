<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Services\CoachService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CoachController extends Controller
{
    public function index(Request $request)
    {
        $messages = ChatMessage::where('user_id', $request->user()->id)
            ->orderByDesc('id')->limit(50)->get()->reverse()
            ->map(fn ($m) => ['role' => $m->role, 'content' => $m->content])
            ->values();

        return view('coach', compact('messages'));
    }

    public function message(Request $request, CoachService $coach)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:500'],
        ]);

        $user = $request->user();

        // Last ~10 messages as context, must start with a user message
        $history = ChatMessage::where('user_id', $user->id)
            ->orderByDesc('id')->limit(9)->get()->reverse()
            ->map(fn ($m) => ['role' => $m->role, 'content' => $m->content])
            ->values()->all();

        while ($history && $history[0]['role'] !== 'user') {
            array_shift($history);
        }

        $history[] = ['role' => 'user', 'content' => $data['message']];

        try {
            $reply = $coach->reply($user, $history);
        } catch (\Throwable $e) {
            Log::error('AI Coach error: '.$e->getMessage());

            return response()->json([
                'message' => 'The coach is unavailable right now. Please try again in a moment.',
            ], 502);
        }

        // Save only after a successful reply, so history never has a dangling message
        ChatMessage::create(['user_id' => $user->id, 'role' => 'user', 'content' => $data['message']]);
        ChatMessage::create(['user_id' => $user->id, 'role' => 'assistant', 'content' => $reply]);

        return response()->json(['reply' => $reply]);
    }
}