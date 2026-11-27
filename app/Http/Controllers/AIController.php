<?php

namespace App\Http\Controllers;

use App\Services\AI\AIService;
use Illuminate\Http\Request;

class AIController extends Controller
{
    protected AIService $ai;

    public function __construct(AIService $ai)
    {
        $this->ai = $ai;
    }

    public function playground()
    {
        abort_unless(config('ai.enabled'), 404);

        $defaultModel = config('ai.default_model', 'ag/gemini-3-flash');
        $models = $this->ai->models();

        return view('admin.ai.playground', compact('defaultModel', 'models'));
    }

    public function chat(Request $request)
    {
        abort_unless(config('ai.enabled'), 404);

        $request->validate([
            'model' => 'required|string',
            'message' => 'required|string',
        ]);

        $reply = $this->ai->chat(
            $request->model,
            $request->message
        );

        return response()->json($reply);
    }
}
