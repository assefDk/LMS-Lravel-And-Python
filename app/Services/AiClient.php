<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;


class AiClient
{
    protected ?string $baseUrl;
    protected ?string $apiKey;

    public function __construct()
    {
        $this->baseUrl = config('services.ai.base_url');
        $this->apiKey = config('services.ai.key');
    }

    protected function client()
    {
        return Http::withHeaders([
            'X-API-Key' => $this->apiKey,
        ]);
    }

    public function summarize($text, $sentences = 3, $lang = 'ar')
    {
        $resp = $this->client()->post(rtrim($this->baseUrl, '/').'/v1/summarize', [
            'text' => $text,
            'sentences' => $sentences,
            'lang' => $lang,
        ]);

        return $resp->json();
    }


    public function quiz($text, $questions = 5, $lang = 'ar')
    {
        $resp = $this->client()->post(rtrim($this->baseUrl, '/').'/v1/quiz', [
            'text' => $text,
            'questions' => $questions,
            'lang' => $lang,
        ]);

        return $resp->json();
    }

    public function generateQuestion(Request $request)
    {
        $response = Http::withHeaders([
            'X-API-KEY' => config('services.ai.key'),
        ])->post('http://127.0.0.1:8001/v1/generate-question', [
            'question_text' => $request->question_text,
            'type' => $request->type,
            'lang' => 'ar'
        ]);

        return response()->json($response->json());
    }


}
