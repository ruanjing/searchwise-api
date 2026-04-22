<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ZhipuAIService
{
    private string $apiKey;
    private string $baseUrl = 'https://open.bigmodel.cn/api/paas/v4/chat/completions';
    private string $model;

    public function __construct()
    {
        $this->apiKey = config('services.zhipu.api_key');
        $this->model = config('services.zhipu.model', 'glm-4-plus');
    }

    public function summarizeSearchResults(string $query, array $results): string
    {
        $prompt = $this->buildPrompt($query, $results);

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ])->post($this->baseUrl, [
                'model' => $this->model,
                'messages' => [
                    ['role' => 'system', 'content' => $this->getSystemPrompt()],
                    ['role' => 'user', 'content' => $prompt],
                ],
                'temperature' => 0.5,
                'max_tokens' => 1000,
            ]);

            if ($response->failed()) {
                Log::error('ZhipuAI API error', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
                return 'Unable to generate summary at this time.';
            }

            return $response->json('choices.0.message.content', 'No summary available.');
        } catch (\Exception $e) {
            Log::error('ZhipuAI API exception', ['error' => $e->getMessage()]);
            return 'Unable to generate summary at this time.';
        }
    }

    private function buildPrompt(string $query, array $results): string
    {
        $resultsText = collect($results)->take(3)->map(function ($r, $i) {
            return ($i + 1) . ". Title: {$r['title']}\n   URL: {$r['url']}\n   Snippet: {$r['snippet']}";
        })->join("\n\n");

        return "Search query: \"{$query}\"\n\nTop results:\n{$resultsText}\n\n"
             . "Please provide a concise, helpful summary synthesizing the key information "
             . "from these top results. Include key takeaways, compare different perspectives "
             . "from the sources, and highlight the most relevant information. "
             . "Respond in the same language as the query.";
    }

    private function getSystemPrompt(): string
    {
        return "You are SearchWise AI, a helpful search assistant. Your job is to "
             . "summarize search results concisely. Provide key takeaways, compare "
             . "different perspectives from the sources, and highlight the most "
             . "relevant information. Format your response in markdown. "
             . "Be concise but informative. Always respond in the same language as the user's query.";
    }
}
