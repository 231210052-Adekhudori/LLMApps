<?php

return [
    'model' => env('OLLAMA_CHAT_MODEL'),
    'prompt_path' => resource_path('prompts/teller.txt'),
    'document_path' => resource_path('prompts/dokumen.txt'),
    'options' => ['temperature' => 0.0, 'top_p' => 0.9, 'num_ctx' => 4096, 'max_tokens' => null],
];