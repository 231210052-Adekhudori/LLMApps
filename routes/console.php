<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('chat:uji {pertanyaan}', function (string $pertanyaan) {
    $user = \App\Models\User::first() ?? \App\Models\User::factory()->create();
    $request = \Illuminate\Http\Request::create('/chat', 'POST', ['message' => $pertanyaan]);
    $request->setUserResolver(fn () => $user);

    $response = app()->call([app(\App\Http\Controllers\ChatController::class), 'store'], ['request' => $request]);
    $this->line($response->getData()->raw);
});