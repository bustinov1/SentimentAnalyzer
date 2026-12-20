<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Review;


class SentimentController extends Controller
{
        public function analyze(Request $request)
    {
        $validated = $request->validate([
            'text' => 'required|string|min:3|max:2000',
        ]);

        try {
            $response = Http::timeout(90)
                ->withHeaders([
                    'ngrok-skip-browser-warning' => 'true'
                ])
                ->post(
                    rtrim(config('services.ai.url'), '/') . '/analyze',
                    [
                        'text' => $validated['text']
                    ]
                );

            if (!$response->successful()) {
                return back()->withInput()->with(
                    'error',
                    'Помилка AI-сервера: ' . $response->status()
                );
            }

            $data = $response->json();

            Review::create([
    'review_text' => $data['text'],
    'sentiment' => $data['sentiment'],
    'model_label' => $data['label'],
    'confidence' => $data['confidence'],
]);
        
            return view('analyzer', [
                'result' => $data['sentiment'],
                'confidence' => $data['confidence'],
                'originalText' => $data['text']
            ]);

        } catch (\Exception $e) {
            return back()->withInput()->with(
                'error',
                'Не вдалося підключитися до AI-сервера. Перевірте Google Colab.'
            );
        }
    }
}
