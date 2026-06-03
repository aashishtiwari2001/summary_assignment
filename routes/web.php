<?php

use Illuminate\Support\Facades\Route;
use HosseinHezami\LaravelGemini\Facades\Gemini;

Route::get('/ai-test', function () {
       $response = Gemini::text()
        ->model('gemini-2.5-flash')
        ->prompt('Summarize the benefits of using Laravel for web development.')
        ->maxTokens(2048) 
        ->generate();

    return response()->json([
        'summary' => $response->content(),
    ]);
});

Route::get('/', function () {
    return view('welcome');
});
