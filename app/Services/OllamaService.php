<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class OllamaService
{
    public function chat(string $model, array $messages, array $options = []): string
    {
        $options = array_filter($options, fn ($value) => $value !== null);

        $format = $options['format'] ?? null;
        unset($options['format']);

        if (isset($options['max_tokens'])) {
            $options['num_predict'] = $options['max_tokens'];
            unset($options['max_tokens']);
        }

        $payload = ['model' => $model, 'messages' => $messages, 'stream' => false];

        if ($options !== []) {
            $payload['options'] = $options;
        }

        if ($format !== null) {
            $payload['format'] = $format;
        }

        return Http::baseUrl(config('services.ollama.base_url'))
            ->timeout(config('services.ollama.timeout'))
            ->post('/api/chat', $payload)
            ->throw()
            ->json('message.content', '');
    }
}
