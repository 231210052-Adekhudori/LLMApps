<?php

namespace App\Http\Controllers;

use App\Models\ChatSession;
use App\Services\OllamaService;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function store(Request $request, OllamaService $ollama)
    {
        $data = $request->validate([
            'message' => 'required|string|max:2000',
            'ai_persona_id' => 'nullable|integer',
        ]);

        $persona = isset($data['ai_persona_id'])
            ? $request->user()->aiPersonas()->findOrFail($data['ai_persona_id'])
            : null;

        $options = [];
        foreach (config('chat.options') as $key => $default) {
            $options[$key] = $persona?->$key ?? $default;
        }

        $session = ChatSession::create([
            'user_id' => $request->user()->id,
            'ai_persona_id' => $persona?->id,
            'system_prompt' => $persona?->system_prompt ?? file_get_contents(config('chat.prompt_path')),
        ] + $options);

        $session->messages()->create(['role' => 'user', 'content' => $data['message']]);

        $system = $session->system_prompt."\n\nDOKUMEN\n".file_get_contents(config('chat.document_path'));

        $messages = $session->messages()->orderBy('id')->get(['role', 'content'])->toArray();
        array_unshift($messages, ['role' => 'system', 'content' => $system]);

        $model = $persona?->default_model
            ?: config('chat.model')
            ?: config('services.ollama.default_model');

        $answer = $ollama->chat($model, $messages, $options + ['format' => 'json']);

        $session->messages()->create(['role' => 'assistant', 'content' => $answer]);

        return response()->json(['chat_session_id' => $session->id, 'raw' => $answer]);
    }
}