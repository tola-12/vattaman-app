<?php

namespace App\Http\Controllers;

use App\Services\VattamanAiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AiChatController extends Controller
{
    public function __invoke(Request $request, VattamanAiService $aiService): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:500'],
        ]);

        $reply = $aiService->ask($request->user(), $validated['message']);

        return response()->json([
            'success' => true,
            'reply' => $reply,
        ]);
    }
}
