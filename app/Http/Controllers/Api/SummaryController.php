<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\UsageTrackingService;
use App\Services\ZhipuAIService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SummaryController extends Controller
{
    public function __construct(
        private ZhipuAIService $aiService,
        private UsageTrackingService $usageService
    ) {}

    public function generate(Request $request): JsonResponse
    {
        $request->validate([
            'query' => 'required|string|max:500',
            'results' => 'required|array|min:1|max:3',
            'results.*.title' => 'required|string',
            'results.*.url' => 'required|url',
            'results.*.snippet' => 'nullable|string',
        ]);

        $user = $request->user();

        // Check usage limit
        if (!$this->usageService->canUseFeature($user, 'ai_summary')) {
            return response()->json([
                'error' => 'Daily AI summary limit reached. Upgrade to Pro for unlimited summaries.',
                'upgrade_url' => '/api/v1/subscription/checkout',
            ], 429);
        }

        // Record usage
        $this->usageService->recordUsage($user, 'ai_summary', $request->input('query'));

        // Generate summary
        $summary = $this->aiService->summarizeSearchResults(
            $request->input('query'),
            $request->results
        );

        $limits = $user->getLimits();
        $todayUsage = $this->usageService->getTodayUsage($user);

        return response()->json([
            'summary' => $summary,
            'sources' => collect($request->results)->map(fn ($r) => [
                'title' => $r['title'],
                'url' => $r['url'],
            ])->toArray(),
            'usage' => [
                'used_today' => $todayUsage['ai_summary'],
                'daily_limit' => $limits['max_ai_summaries_per_day'],
            ],
        ]);
    }
}
